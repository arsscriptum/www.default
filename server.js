'use strict';
/*
 * LAN map backend. No dependencies, Node 12+.
 * Serves index.html and /api/status. Read-only: probes come only from hosts.json,
 * nothing from HTTP requests reaches a shell or a socket.
 *
 * Env: PORT (8080), INTERVAL_MS (10000), SLOW_MS (1000)
 */
var http = require('http');
var net = require('net');
var fs = require('fs');
var path = require('path');
var cp = require('child_process');

var PORT = parseInt(process.env.PORT || '8080', 10);
var INTERVAL_MS = parseInt(process.env.INTERVAL_MS || '10000', 10);
var SLOW_MS = parseInt(process.env.SLOW_MS || '1000', 10);
var TCP_TIMEOUT_MS = 2000;
var PING_TIMEOUT_S = 2;

var CONFIG_PATH = path.join(__dirname, 'hosts.json');
var INDEX_PATH = path.join(__dirname, 'index.html');

var config = { subnets: [], hosts: [] };
var cache = { updated: null, hosts: [] };
var running = false;

function loadConfig() {
  var raw;
  try {
    raw = JSON.parse(fs.readFileSync(CONFIG_PATH, 'utf8'));
    if (raw && raw.hosts && raw.subnets) {
      config = raw;
    }
  } catch (e) {
    console.error('hosts.json: ' + e.message + ' (keeping previous config)');
  }
}

function subnetOf(ip) {
  var i;
  for (i = 0; i < config.subnets.length; i++) {
    if (ip.indexOf(config.subnets[i].prefix) === 0) {
      return config.subnets[i].id;
    }
  }
  return config.subnets.length ? config.subnets[0].id : '';
}

function pingHost(ip, cb) {
  var args = ['-c', '1', '-W', String(PING_TIMEOUT_S), ip];
  cp.execFile('ping', args, { timeout: (PING_TIMEOUT_S + 2) * 1000 }, function (err, stdout) {
    var m;
    if (err) {
      cb(null);
      return;
    }
    m = /time[=<]([\d.]+)\s*ms/.exec(String(stdout));
    cb(m ? parseFloat(m[1]) : null);
  });
}

function tcpProbe(ip, port, cb) {
  var start = Date.now();
  var done = false;
  var s = new net.Socket();

  function fin(open) {
    if (done) {
      return;
    }
    done = true;
    s.destroy();
    cb({ port: port, open: open, ms: open ? Date.now() - start : null });
  }

  s.setTimeout(TCP_TIMEOUT_MS);
  s.once('connect', function () { fin(true); });
  s.once('timeout', function () { fin(false); });
  s.once('error', function () { fin(false); });
  s.connect(port, ip);
}

function classify(pingMs, ports) {
  var open = ports.filter(function (p) { return p.open; });
  var closed = ports.filter(function (p) { return !p.open; });

  if (pingMs === null && open.length === 0) {
    return { state: 'down', reason: ports.length ? 'no ping, ports closed' : 'no ping reply' };
  }
  if (closed.length) {
    return {
      state: 'degraded',
      reason: 'port ' + closed.map(function (p) { return p.port; }).join(', ') + ' closed'
    };
  }
  if (pingMs !== null && pingMs > SLOW_MS) {
    return { state: 'degraded', reason: 'slow ping ' + Math.round(pingMs) + ' ms' };
  }
  if (pingMs === null) {
    return { state: 'up', reason: 'no ICMP reply, ports open' };
  }
  return { state: 'up', reason: '' };
}

function probeHost(h, cb) {
  var pending = 1 + h.ports.length;
  var pingMs = null;
  var results = [];

  function finish() {
    var c;
    pending--;
    if (pending > 0) {
      return;
    }
    results.sort(function (a, b) { return a.port - b.port; });
    c = classify(pingMs, results);
    cb({
      id: h.id,
      device: h.device,
      name: h.name,
      aliases: h.aliases || [],
      ip: h.ip,
      subnet: subnetOf(h.ip),
      model: h.model || '',
      role: h.role || '',
      link: h.link || '',
      sshUser: h.sshUser || '',
      state: c.state,
      reason: c.reason,
      pingMs: pingMs,
      ports: results
    });
  }

  pingHost(h.ip, function (ms) { pingMs = ms; finish(); });
  h.ports.forEach(function (p) {
    tcpProbe(h.ip, p, function (r) { results.push(r); finish(); });
  });
}

function cycle() {
  var hosts;
  var out = [];
  var left;

  if (running) {
    return;
  }
  running = true;
  loadConfig();
  hosts = config.hosts;
  left = hosts.length;

  if (!left) {
    running = false;
    setTimeout(cycle, INTERVAL_MS);
    return;
  }

  hosts.forEach(function (h) {
    probeHost(h, function (r) {
      out.push(r);
      left--;
      if (left === 0) {
        out.sort(function (a, b) {
          return hosts.findIndex(function (x) { return x.id === a.id; }) -
                 hosts.findIndex(function (x) { return x.id === b.id; });
        });
        cache = { updated: new Date().toISOString(), hosts: out };
        running = false;
        setTimeout(cycle, INTERVAL_MS);
      }
    });
  });
}

var server = http.createServer(function (req, res) {
  var url = req.url.split('?')[0];

  if (req.method !== 'GET') {
    res.writeHead(405);
    res.end();
    return;
  }
  if (url === '/api/status') {
    res.writeHead(200, { 'Content-Type': 'application/json', 'Cache-Control': 'no-store' });
    res.end(JSON.stringify({
      updated: cache.updated,
      intervalMs: INTERVAL_MS,
      subnets: config.subnets,
      hosts: cache.hosts
    }));
    return;
  }
  if (url === '/' || url === '/index.html') {
    fs.readFile(INDEX_PATH, function (err, buf) {
      if (err) {
        res.writeHead(500);
        res.end('index.html missing');
        return;
      }
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8', 'Cache-Control': 'no-store' });
      res.end(buf);
    });
    return;
  }
  res.writeHead(404);
  res.end();
});

loadConfig();
cycle();
server.listen(PORT, '0.0.0.0', function () {
  console.log('LAN map on http://0.0.0.0:' + PORT + '  (poll ' + INTERVAL_MS + ' ms)');
});

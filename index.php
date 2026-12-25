<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="static/fonts/load.css" rel="stylesheet">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><text y='13' font-size='13'>&#9211;</text></svg>">
    
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <title>Links</title>
    
    <style>

        /* Palette for the Plex reset card (.doaction, .status, #resetplex-log).
           These were referenced but never defined, so the button rendered
           unstyled. */
        :root {
            --card:  rgba(255, 255, 255, 0.8);
            --line:  #c3c8d2;
            --fg:    #333;
            --muted: #6a7180;
            --ok:    #2e7d32;
            --err:   #c62828;
            --busy:  #1565c0;
        }

        .new-card {
            width: min(760px, 100%);
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px;
        }

        .new-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        body {
            background-image: url('static/img/brickwall_darker.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            flex-direction: column;
            align-items: center;
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            font-size: 5em;
            color: #333;
            font-family: "Libre Barcode 39 Text", "Bungee Spice";
            font-weight: 600;
            font-style: normal;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 1600px;
        }
        .item {
            font-family: "Audiowide", "Bungee Spice";
            font-optical-sizing: auto;
            font-weight: 200;
            font-style: normal;
            width: 375px;
            height: 375px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            margin: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .item img {
            width: 128px;
            height: 128px;
            cursor: pointer;
        }
        .item-name {
            font-size: 1.2em;
            font-weight: bold;
            margin-top: 10px;
            color: #333;
        }
        .description {
            color: #555;
            margin-top: 5px;
        }
        .status-section {
            margin: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .buttons {
            margin-top: 10px;
        }
        .buttons button {
            padding: 10px 20px;
            margin-right: 10px;
            font-size: 16px;
            cursor: pointer;
        }
        .normalbtn {
            margin-top: 1px;
        }
        .host { color: var(--muted); font-weight: 400; }

        .status { margin: 4px 0 0; color: var(--muted); font-size: 13px; }
        .status.ok  { color: var(--ok); }
        .status.err { color: var(--err); }
        .status.busy { color: var(--busy); }

        /* The icon */
        .doaction {
            flex: none;
            width: 96px;
            height: 96px;
            margin-top: 12px;
            border: 2px solid var(--line);
            border-radius: 50%;
            background: #f4f6fa;
            color: var(--fg);
            font-size: 46px;
            line-height: 1;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background .15s, color .15s, border-color .15s;
        }
        .doaction:hover:not(:disabled) { background: #e6eaf2; }
        .doaction:focus-visible { outline: 2px solid #5b8cff; outline-offset: 2px; }
        .doaction:disabled { cursor: progress; }
        .doaction.spin { animation: spin 1s linear infinite; color: var(--busy); border-color: var(--busy); }
        .doaction.ok   { color: var(--ok);  border-color: var(--ok); }
        .doaction.err  { color: var(--err); border-color: var(--err); }
        @keyframes spin { to { transform: rotate(360deg); } }

        #resetplex-log {
            margin: 14px 0 0;
            padding: 10px;
            width: 90%;
            text-align: left;
            max-height: 120px;
            overflow: auto;
            background: #101217;
            border: 1px solid var(--line);
            border-radius: 8px;
            font: 12.5px/1.45 ui-monospace, "SFMono-Regular", Menlo, Consolas, monospace;
            white-space: pre-wrap;
            word-break: break-word;
            color: #cfd4dd;
        }


    </style>

</head>
<body>
    <!--    <div class="status-section">
        <h2>Torrents-Tracker Status</h2>
        <img src="localservers/misc/trackers-dashboard_small.png" alt="Trackers Dashboard" width="450" height="450" usemap="#image-map">

        <map name="image-map">
            <area shape="rect" coords="35,175,145,200" alt="Status" href="#" id="status-button">
            <area shape="rect" coords="160,165,280,190" alt="Start Tracker" href="#" id="start-button">
            <area shape="rect" coords="295,165,420,190" alt="Stop Tracker" href="#" id="stop-button">
        </map>

        <p>Current State: <?php echo htmlspecialchars($state); ?></p>
    </div>
    -->
    <h1>Links</h1>

    <div class="container">
        <?php
        $stateFile = '/tmp/torrents-tracker/current_state';
        $state = 'unknown';

        if (file_exists($stateFile)) {
            $state = trim(file_get_contents($stateFile));
        }

        $stateColors = [
            'offline' => 'white',
            'building' => '#5fcdfa',
            'active' => '#006600',
            'unknown' => 'black'
        ];

        $color = $stateColors[$state] ?? 'black';

        $jsonFile = '/home/www/default/links.json';

        if (file_exists($jsonFile)) {
            $jsonData = file_get_contents($jsonFile);
            $links = json_decode($jsonData, true);

            if ($links && is_array($links)) {

                // NEW ITEM BEFORE THE LOOP
                ///////////////////////
                echo "<div class='item'>";
                    
                echo "<div>";
                echo "<h2><span class='host'>Restart </span> Plex</h2>";
                echo "<p id='resetplex-status' class='status'>press to reset</p>";
                echo "</div>";
                echo "<button id='btn-resetplex' class='doaction' title='Reset Plex' aria-label='Reset Plex'>&#x27F3;</button>";
                echo "<pre id='resetplex-log' hidden aria-live='polite'></pre>";
                echo "</div>";
                /////////////////////////////////////
                   
                foreach ($links as $link) {
                    $name = htmlspecialchars($link['Name']);
                    $url = htmlspecialchars($link['Link']);
                    $image = htmlspecialchars($link['Image']);
                    $description = htmlspecialchars($link['Description']);

                    echo "<div class='item'>";
                    echo "<div class='item-name'>{$name}</div>";
                    echo "<a href='{$url}' target='_blank'><img src='{$image}' alt='{$name}'></a>";
                    echo "<div class='description'>{$description}</div>";
                    echo "</div>";
                }
                
                
                
            } else {
                echo "<p>No links found in the JSON file.</p>";
            }
        } else {
            echo "<p>Error: JSON file not found.</p>";
        }
        ?>
    </div>
    
    <script>
        'use strict';
        //
        // The reset icon: opens the SSE stream, streams resetplex.sh output into the
        // <pre>, and reflects stop/start/ready in the button + status line.
        //

        (function () {
            const ENDPOINT = '/api/actions/resetplex';
            const btn = document.getElementById('btn-resetplex');
            const log = document.getElementById('resetplex-log');
            const status = document.getElementById('resetplex-status');
            if (!btn || !log) return;   // card not on the page

            let es = null;

            function setStatus(text, cls) {
                if (!status) return;
                status.textContent = text;
                status.className = 'status' + (cls ? ' ' + cls : '');
            }

            function append(line) {
                const atBottom = log.scrollHeight - log.scrollTop - log.clientHeight < 40;
                log.hidden = false;
                log.textContent += line + '\n';
                if (atBottom) log.scrollTop = log.scrollHeight;
            }

            function busy() {
                btn.disabled = true;
                btn.classList.remove('ok', 'err');
                btn.classList.add('spin');
                setStatus('Resetting…', 'busy');
            }

            function settle(code) {
                btn.disabled = false;
                btn.classList.remove('spin');
                btn.classList.add(code === 0 ? 'ok' : 'err');
                setStatus(code === 0 ? 'Plex is running' : 'Reset failed (exit ' + code + ')',
                          code === 0 ? 'ok' : 'err');
            }

            function listen() {
                busy();
                es = new EventSource(ENDPOINT);

                es.addEventListener('line', (e) => append(JSON.parse(e.data)));

                es.addEventListener('done', (e) => {
                    const code = JSON.parse(e.data).code;
                    es.close();
                    es = null;
                    settle(code);
                });

                es.onerror = () => {
                    // Transport dropped (server restart, network blip). The reset on
                    // mini keeps going; the state endpoint tells us where it ended up.
                    if (!es) return;
                    es.close();
                    es = null;
                    setStatus('Lost the stream, checking…', 'busy');
                    setTimeout(resync, 1500);
                };
            }

            function resync() {
                fetch(ENDPOINT + '/state', { cache: 'no-store' })
                    .then((r) => r.json())
                    .then((s) => {
                        if (s.running) { attachRunning(s); return; }
                        if (s.id === null) { btn.disabled = false; btn.classList.remove('spin'); setStatus('Ready'); return; }
                        log.hidden = s.lines.length === 0;
                        log.textContent = s.lines.join('\n') + (s.lines.length ? '\n' : '');
                        log.scrollTop = log.scrollHeight;
                        settle(s.code);
                    })
                    .catch(() => {
                        btn.disabled = false;
                        btn.classList.remove('spin');
                        btn.classList.add('err');
                        setStatus('Backend unreachable', 'err');
                    });
            }

            function attachRunning(s) {
                // A reset is already in flight (another tab, or this page was
                // reloaded mid-reset): follow it instead of starting another.
                log.textContent = '';
                log.hidden = true;
                listen();
            }

     

            btn.addEventListener('click', () => {
                // Already streaming: a reset is in flight, let it run.
                if (es) return;
                log.textContent = '';
                log.hidden = true;
                listen();
            });

            // On load, show the last run or join one in progress.
            resync();
        })();

        async function sendPostRequest(action_id) {
            const url = '/doaction.php';

            // Prepare raw URL-encoded data
            const data = new URLSearchParams({
                DO_ACTION: action_id,
                sentAt: new Date().toISOString()
            }).toString();

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: data // Send raw URL-encoded data
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                console.log('Response:', result);
            } catch (error) {
                console.error('Error:', error);
            }
        }
        async function postData(url, data) {
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const result = await response.json();
                alert(result.message);
            } catch (error) {
                console.error('Fetch error:', error);
                alert('An unexpected error occurred.');
            }
        }

        // The tracker image-map above is commented out, so these ids may not
        // exist; binding blind threw and took the rest of this script with it.
        const onClick = (id, action) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('click', (event) => {
                event.preventDefault();
                sendPostRequest(action);
            });
        };

        onClick('start-button', "START");
        onClick('stop-button', "STOP");
        onClick('status-button', "GET_STATUS");



    </script>



</body>
</html>

<?php
/*
==========================================================
   common.php - Common Functions and Utilities
==========================================================
*/


Class log {

  const USER_ERROR_DIR = '/tmp/wwwdefault_user-error.log';
  const GENERAL_ERROR_DIR ='/tmp/wwwdefault_general-error.log';

   // User Errors...
    public function user($msg,$username) {
      $date = date('d.m.Y h:i:s');
      $log = $msg."   |  Date:  ".$date."  |  User:  ".$username."\n";
      error_log($log, 3, self::USER_ERROR_DIR);
    }

    //General Errors...

    public function general($msg){
      $date = date('d.m.Y h:i:s');
      $log = $msg."   |  Date:  ".$date."\n";
      error_log($msg."   |  Tarih:  ".$date, 3, self::GENERAL_ERROR_DIR);
    }
}



//$log = new log();
//$log->user($msg,$username); //use for user errors
//$log->general($msg); //use for general errors


function out_stderr($error_msg) {
        $stderr = fopen('php://stderr', 'w'); 
        fwrite($stderr,$error_msg); 
        fclose($stderr); 
}

function out_logfile($log, $clear = true){
  file_put_contents('/tmp/www_default-php.log', (is_object($log) || is_array($log) || is_resource($log) ? json_encode($log, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : $log), (!$clear) ? FILE_APPEND : 0);
}




// Retrieve all wwwlogs entries, optionally with limit
function get_wwwlogs($limit = 50) {
    global $db;
    $res = $db->query("SELECT * FROM wwwlogs ORDER BY visit_time DESC LIMIT $limit");
    $logs = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $logs[] = $row;
    return $logs;
}

// Retrieve all sysusagelogs entries, optionally with filter, limit
function get_sysusagelogs($event_type = null, $username = null, $since = null, $until = null, $limit = 100) {
    global $db;
    $where = [];
    if ($event_type) $where[] = "event_type = '".SQLite3::escapeString($event_type)."'";
    if ($username) $where[] = "username = '".SQLite3::escapeString($username)."'";
    if ($since) $where[] = "event_time >= '".SQLite3::escapeString($since)."'";
    if ($until) $where[] = "event_time <= '".SQLite3::escapeString($until)."'";
    $where_sql = $where ? "WHERE ".implode(" AND ", $where) : "";
    $sql = "SELECT * FROM sysusagelogs $where_sql ORDER BY event_time DESC LIMIT $limit";
    $res = $db->query($sql);
    $logs = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $logs[] = $row;
    return $logs;
}

// Display system up/down times in a pretty HTML table
function show_sys_ups_downs($limit = 50) {
    $entries = get_sysusagelogs('up', 'system', null, null, $limit*2);
    $downs   = get_sysusagelogs('down', 'system', null, null, $limit*2);
    // Merge and sort by event_time
    $all = array_merge($entries, $downs);
    usort($all, function($a,$b){return strcmp($b['event_time'],$a['event_time']);});
    echo '<h2>System Up/Down Events</h2><table border=1 cellpadding=6 style="border-collapse:collapse;">';
    echo '<tr style="background:#eee;"><th>Time</th><th>Event</th><th>Details</th></tr>';
    foreach($all as $row) {
        $color = $row['event_type']=='up' ? '#cfc' : ($row['event_type']=='down' ? '#fcc' : '#fff');
        echo "<tr style='background:$color'>";
        echo '<td>'.htmlspecialchars($row['event_time']).'</td>';
        echo '<td>'.htmlspecialchars(strtoupper($row['event_type'])).'</td>';
        echo '<td>'.htmlspecialchars($row['details']).'</td>';
        echo '</tr>';
    }
    echo '</table>';
}

// Display user login/logout history in a pretty HTML table
function show_user_logins($username = null, $since = null, $until = null, $limit = 100) {
    $entries = get_sysusagelogs(null, $username, $since, $until, $limit);
    // Only logins and logouts
    $filtered = array_filter($entries, function($r){
        return ($r['event_type']=='login' || $r['event_type']=='logout');
    });
    echo '<h2>User Login/Logout History'.($username ? ' for '.htmlspecialchars($username):'').'</h2>';
    echo '<table border=1 cellpadding=6 style="border-collapse:collapse;">';
    echo '<tr style="background:#eee;"><th>Time</th><th>User</th><th>Event</th><th>Details</th></tr>';
    foreach($filtered as $row) {
        $color = $row['event_type']=='login' ? '#ccf' : ($row['event_type']=='logout' ? '#ffc' : '#fff');
        echo "<tr style='background:$color'>";
        echo '<td>'.htmlspecialchars($row['event_time']).'</td>';
        echo '<td>'.htmlspecialchars($row['username']).'</td>';
        echo '<td>'.htmlspecialchars(strtoupper($row['event_type'])).'</td>';
        echo '<td>'.htmlspecialchars($row['details']).'</td>';
        echo '</tr>';
    }
    echo '</table>';
}
?>


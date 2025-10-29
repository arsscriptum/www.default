<?php
/*
==========================================================
   log_functions.php - Database Logging Utilities
   For wwwlogs and sysusagelogs in usage_log.sqlite3
==========================================================
*/

require_once __DIR__ . '/db.php';

// ---- LOGGING FUNCTIONS ----

function insert_wwwlog($ip, $user_agent, $uri) {
    global $db;
    $stmt = $db->prepare('INSERT INTO wwwlogs (ip, user_agent, uri) VALUES (?, ?, ?)');
    $stmt->bindValue(1, $ip, SQLITE3_TEXT);
    $stmt->bindValue(2, $user_agent, SQLITE3_TEXT);
    $stmt->bindValue(3, $uri, SQLITE3_TEXT);
    $stmt->execute();
}

function insert_sysusagelog($event_type, $username = null, $details = null) {
    global $db;
    $stmt = $db->prepare('INSERT INTO sysusagelogs (event_type, username, details) VALUES (?, ?, ?)');
    $stmt->bindValue(1, $event_type, SQLITE3_TEXT);
    $stmt->bindValue(2, $username, SQLITE3_TEXT);
    $stmt->bindValue(3, $details, SQLITE3_TEXT);
    $stmt->execute();
}

// ---- RETRIEVAL FUNCTIONS ----

function get_wwwlogs($limit = 50) {
    global $db;
    $res = $db->query("SELECT * FROM wwwlogs ORDER BY visit_time DESC LIMIT $limit");
    $logs = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $logs[] = $row;
    return $logs;
}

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

function get_all_usernames() {
    global $db;
    $res = $db->query("SELECT DISTINCT username FROM sysusagelogs WHERE username IS NOT NULL AND username != '' ORDER BY username ASC");
    $users = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $users[] = $row['username'];
    return $users;
}
?>

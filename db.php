<?php
/*
==========================================================
   db.php - SQLite Database Connection and Utilities
   Provides $db global handle for all database operations.
   Include this file before any DB operations.
==========================================================
*/

$dbfile = __DIR__ . '/db/usagelog.db';
$db = new SQLite3($dbfile);

// Ensure tables exist
$db->exec('CREATE TABLE IF NOT EXISTS wwwlogs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    visit_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip TEXT,
    user_agent TEXT,
    uri TEXT
)');
$db->exec('CREATE TABLE IF NOT EXISTS sysusagelogs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    event_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    event_type TEXT,
    username TEXT,
    details TEXT
)');
?>

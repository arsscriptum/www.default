<?php
require_once 'log_functions.php'; // contains the functions below

insert_wwwlog(
    $_SERVER['REMOTE_ADDR'],
    $_SERVER['HTTP_USER_AGENT'],
    $_SERVER['REQUEST_URI']
);

echo "<h2>Logged www access.</h2>";
?>

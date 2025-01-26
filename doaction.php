<?php

header('Content-Type: application/json');

function out_logfile($error_msg) {
      $logPath = "_debug_php.log";
      $mode = (!file_exists($logPath)) ? 'w':'a';
      $logfile = fopen($logPath, $mode);
      fwrite($logfile, "\r\n". $error_msg);
      fclose($logfile);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method! Only POST is allowed.'
    ]);
    exit;
}

if (!isset($_POST['DO_ACTION'])) {
    echo json_encode([
        'success' => false,
        'message' => 'No action specified in the request.'
    ]);
    exit;
}

$actionType = $_POST['DO_ACTION'];

switch ($actionType) {
    case 'GET_STATUS':
        // Example logic to fetch status
        $stateFile = '/tmp/torrents-tracker/current_state';
        $state = 'unknown';
        if (file_exists($stateFile)) {
            $state = trim(file_get_contents($stateFile));
        }
        out_logfile("IN THE GET_STATUS PROCESS");

        echo json_encode([
            'success' => true,
            'message' => 'Status retrieved successfully!',
            'state' => $state
        ]);
        break;

    case 'START':

        // Execute the start script
        shell_exec('/home/gp/dev/torrents-tracker/scripts/build.sh -a -s');
        echo json_encode([
            'success' => true,
            'message' => 'Tracker started successfully!'
        ]);
        break;

    case 'STOP':
        // Execute the stop script
        shell_exec('/home/gp/dev/torrents-tracker/scripts/run.sh -s');
        echo json_encode([
            'success' => true,
            'message' => 'Tracker stopped successfully!'
        ]);
        break;

    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action type specified.'
        ]);
        break;
}
exit;

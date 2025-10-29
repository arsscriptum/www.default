<?php
require_once 'db.php';
require_once 'common.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="static/fonts/load.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <title>Room</title>
    <style>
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
        .center-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex: 1 1 auto;
            width: 100%;
        }
        .log-table-section {
            margin: 40px 0;
            padding: 24px;
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
            max-width: 900px;
            width: 95%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1.1em;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #e3e3e3;
        }
    </style>
</head>
<body>
    <h1>VIEW USAGE LOGS</h1>
    <div class="center-content">
        <div class="log-table-section">
            <?php show_sys_ups_downs(); ?>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="static/fonts/load.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <title>Links</title>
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
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            max-width: 1600px; /* Allows up to 4 items per line with spacing */
        }
        .item {
    font-family: "Audiowide", "Bungee Spice";
    font-optical-sizing: auto;
    font-weight: 200;
    font-style: normal;
            width: 375px;
            height: 375px;
            background-color: rgba(255, 255, 255, 0.8); /* Slightly transparent white background */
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
        .status-section, .control-section {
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
        .headset {
            fill: <?= htmlspecialchars($color); ?>;
        }
    </style>

</head>
<body>
    <!-- First Subdivision: Status Display -->
    <div class="status-section">
        <h2>Torrents-Tracker Status</h2>
        <img src="localservers/misc/trackers-dashboard_small.png" alt="HTML5 Icon" width="450" height="450">
        <p>Current State: <?= htmlspecialchars($state); ?></p>
    </div>
<h1>Links</h1>

<div class="container">
<?php

// Path to the state file
$stateFile = '/tmp/torrents-tracker/current_state';

// Default state
$state = 'unknown';

// Read the state from the file if it exists
if (file_exists($stateFile)) {
    $state = trim(file_get_contents($stateFile));
}

// Map states to colors
$stateColors = [
    'offline' => 'white',
    'building' => '#5fcdfa',
    'active' => '#006600',
    'unknown' => 'black'
];
$color = $stateColors[$state] ?? 'black';

// Handle button clicks
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['start'])) {
        shell_exec('/home/gp/dev/torrents-tracker/scripts/build.sh -a -s > /tmp/torrents-tracker/start.log 2>&1 &');
        $state = 'building'; // Assume the state changes to building
    } elseif (isset($_POST['stop'])) {
        shell_exec('pkill -f "build.sh"'); // Kill the script or associated process
        $state = 'offline'; // Assume the state changes to offline
    }
}
// Path to the JSON file
$jsonFile = '/home/www/default/links.json';

// Check if the file exists
if (file_exists($jsonFile)) {
    // Read the JSON file
    $jsonData = file_get_contents($jsonFile);
    // Decode JSON into an associative array
    $links = json_decode($jsonData, true);

    // Check if decoding was successful and if links are available
    if ($links && is_array($links)) {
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


    <!-- Second Subdivision: Control Buttons -->
    <div class="control-section">
        <h2>Control Torrents-Tracker</h2>
        <form method="post">
            <div class="buttons">
                <button type="submit" name="start">Start</button>
                <button type="submit" name="stop">Stop</button>
            </div>
        </form>
    </div>


</div>
</body>
</html>

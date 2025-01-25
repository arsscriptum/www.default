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
    <!-- First Subdivision: Status Display -->
    <div class="status-section">
        <h2>Torrents-Tracker Status</h2>
        <svg
          id="Layer_1"
          data-name="Layer 1"
          xmlns="http://www.w3.org/2000/svg"
          version="1.1"
          viewBox="0 0 350 350"
        >
          <path
            class="headset"
            stroke-width="0px"
            d="M261.3,286.1v-12.2h-22.1c-16.4,0-27-10.6-27-26.8v-45.5c0-16.2,10.4-26.5,26.6-26.6h22.6c0-10,.3-19.6,0-29.2-1.6-39.5-30.8-73.2-69.7-80.8-38.1-7.5-76.4,12.3-93.6,47.7-9.5,19.7-10.4,40.3-9.2,62.2,7.7,0,15.3-.4,22.9.1,4.7.3,9.7,1.3,13.8,3.5,8.2,4.3,12.1,11.9,12.3,21,.3,16.5.3,33,0,49.5-.2,14.1-11.3,24.7-25.5,24.8-10.3.1-20.7.7-30.1-5.1-11.6-7.2-18.2-17.5-18.3-31.3-.2-29-.4-58,0-87,.8-50.8,35.5-95.7,84.7-108,50.6-12.6,103.1,11.8,126.4,59.3,7.6,15.5,11.1,32,11,49.3-.1,40.3,0,80.7,0,121s-15.7,38.9-38.9,38.9h-57.5c-8.6,0-14.5-5-14.5-12.4s5.9-12.4,14.6-12.4h71.5,0Z"
          />
        </svg>
        <p>Current State: <?= htmlspecialchars($state); ?></p>
    </div>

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

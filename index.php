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

        document.getElementById('start-button').addEventListener('click', (event) => {
            event.preventDefault();
            sendPostRequest("START");
        });

        document.getElementById('stop-button').addEventListener('click', (event) => {
            event.preventDefault();
            sendPostRequest("STOP");
        });

        document.getElementById('status-button').addEventListener('click', (event) => {
            event.preventDefault();
            sendPostRequest("GET_STATUS");
        });
    </script>
</body>
</html>

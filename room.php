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
   
    <h1>Room</h1>

<div style="display: flex; justify-content: center; align-items: center; height: 70vh; width: 100%;">
    <video controls autoplay muted loop style="max-width: 80vw; max-height: 60vh; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,0.4); background: #111;">
        <source src="http://mini:81/videoroom.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clipboard Viewer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: url('static/img/brickwall_darker.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff; /* Adjust text color for better contrast */
        }
        .container {
            display: grid;
            grid-template-rows: auto 1fr;
            gap: 20px;
            align-items: center;
            padding: 20px;
        }
        .group-box {
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 5px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            width: 80%;
            margin: 0 auto;
            background-color: rgba(0, 0, 0, 0.6); /* Semi-transparent background for readability */
        }
        .group-box h2 {
            margin-top: 0;
            font-size: 18px;
            color: #fff;
        }
        .controls {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .controls input[type="text"],
        .controls input[type="checkbox"],
        .controls button {
            flex: 1 1 auto;
            min-width: 80px;
        }
        .controls input[type="text"] {
            max-width: 120px;
        }
        .controls button {
            width: 20px;
            height: 30px;
            padding: 0;
            text-align: center;
        }
        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            justify-content: center;
        }
        .edit-box {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .edit-box textarea {
            width: 675px;
            height: 325px;
            resize: none;
            overflow: auto;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 14px;
            box-sizing: border-box;
            background-color: #fff; /* White background for better readability */
            color: #000; /* Black text for the textarea */
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Refresh Controls -->
        <div class="group-box">
            <h2>Refresh Controls</h2>
            <form method="POST">
                <div class="controls">
                    <label>
                        <input type="checkbox" name="auto_refresh" id="auto_refresh" checked>
                        Auto-refresh
                    </label>
                    <label>
                        Refresh delay (seconds):
                        <input type="text" name="refresh_delay" id="refresh_delay" value="1">
                    </label>
                    <button type="submit" name="force_refresh">↻</button>
                </div>
            </form>
        </div>

        <!-- Clipboard Content -->
        <div class="content">
            <!-- Current Clipboard -->
            <div class="group-box">
                <h2>Current Clipboard</h2>
                <div class="edit-box">
                    <textarea readonly><?php echo htmlspecialchars(file_get_contents('clipboard.md')); ?></textarea>
                </div>
            </div>

            <!-- Clipboard History -->
            <div class="group-box">
                <h2>Clipboard History</h2>
                <div class="edit-box">
                    <textarea readonly><?php echo htmlspecialchars(file_get_contents('history.md')); ?></textarea>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

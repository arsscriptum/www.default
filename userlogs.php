<?php
require_once 'db.php';
require_once 'common.php';

// Fetch unique usernames for the dropdown
function get_all_usernames() {
    global $db;
    $res = $db->query("SELECT DISTINCT username FROM sysusagelogs WHERE username IS NOT NULL AND username != '' ORDER BY username ASC");
    $users = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) $users[] = $row['username'];
    return $users;
}

// Handle filter form input
$username = $_GET['username'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$limit = 200;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="static/fonts/load.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
    <title>User Logins & Logouts</title>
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
            font-size: 4em;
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
            background: rgba(255,255,255,0.96);
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.11);
            max-width: 1100px;
            width: 97%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1.08em;
        }
        th, td {
            padding: 9px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #e3e3e3;
        }
        /* Filter group styling */
        .group-box {
            margin: 30px 0 16px 0;
            background: rgba(255,255,255,0.91);
            border: 2px solid #bbb;
            border-radius: 14px;
            padding: 22px 28px 18px 28px;
            max-width: 650px;
            min-width: 370px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.09);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        .group-box label {
            margin-right: 14px;
            font-weight: 500;
        }
        .group-row {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .group-row input[type="date"], .group-row select {
            font-size: 1.07em;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bbb;
            background: #f5f5f5;
        }
        .group-row button {
            font-size: 1.07em;
            padding: 7px 22px;
            margin-left: 16px;
            border-radius: 7px;
            border: 1.5px solid #6689d9;
            background: #eaf3ff;
            font-weight: 600;
            color: #245;
            cursor: pointer;
            transition: background 0.13s;
        }
        .group-row button:hover {
            background: #d1e7ff;
        }
    </style>
</head>
<body>
    <h1>USER LOGIN / LOGOUT LOGS</h1>
    <div class="center-content">
        <form class="group-box" method="get" action="">
            <div class="group-row">
                <label for="from">FROM:</label>
                <input type="date" id="from" name="from" value="<?php echo htmlspecialchars($from); ?>">
                <label for="to">TO:</label>
                <input type="date" id="to" name="to" value="<?php echo htmlspecialchars($to); ?>">
            </div>
            <div class="group-row">
                <label for="username">USER:</label>
                <select id="username" name="username">
                    <option value="">-- All Users --</option>
                    <?php foreach(get_all_usernames() as $uname): ?>
                        <option value="<?php echo htmlspecialchars($uname); ?>" <?php if($uname==$username) echo "selected"; ?>>
                            <?php echo htmlspecialchars($uname); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">FILTER RESULTS!</button>
            </div>
        </form>
        <div class="log-table-section">
            <?php
                // Build proper timestamps if present
                $since = $from ? $from . " 00:00:00" : null;
                $until = $to   ? $to   . " 23:59:59" : null;
                show_user_logins($username, $since, $until, $limit);
            ?>
        </div>
    </div>
</body>
</html>


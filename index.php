<?php
$server = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
$protocol = $_SERVER['SERVER_PROTOCOL'] ?? 'Unknown';
$time = date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tor Onion Service</title>

    <style>
        body {
            background: #101018;
            color: #e5e5e5;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: #1c1c28;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 500px;
            width: 85%;
            border: 1px solid #333344;
        }

        h1 {
            color: #a970ff;
        }

        .status {
            color: #4ade80;
            font-weight: bold;
        }

        p {
            color: #aaa;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Welcome to My Onion Service</h1>

        <p>This PHP application is hosted through the Tor network.</p>

        <p class="status">Service Status: Operational</p>

        <hr>

        <p>Hosting Environment: Linux</p>
        <p>Application: PHP</p>
        <p>Server: <?= htmlspecialchars($server, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Server Protocol: <?= htmlspecialchars($protocol, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Server Time: <?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?></p>
        <p>Developer: Ilyess SELLAMI </p>
    </div>
</body>
</html>
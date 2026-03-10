<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION['admin_user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .button {
            flex: 1 1 calc(50% - 15px); /* Responsive two-column layout */
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            background-color: #3498db;
            color: white;
            cursor: pointer;
            text-align: center;
            transition: background 0.3s ease;
            text-decoration: none;
        }

        .button:hover {
            background-color: #2c80b4;
        }

        @media (max-width: 500px) {
            .button {
                flex: 1 1 100%; /* Stack on small screens */
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome, <?= htmlspecialchars($username) ?> 👋</h2>
        <p>This is your admin dashboard.</p>

        <div class="actions">
            <a href="view_users.php" class="button">View Registered Admins</a>
            <a href="manage_categories.php" class="button">Manage DNS Filters</a>
            <a href="manage_domains.php" class="button">Manage Blocked Domains</a>
            <a href="logout.php" class="button">Logout</a>
        </div>
    </div>
</body>
</html>

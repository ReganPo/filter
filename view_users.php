<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$users_file = "users.json";
$users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];
$current_user = $_SESSION['admin_user'];
$message = "";

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_to_delete = $_POST['delete_user'];

    if ($user_to_delete === $current_user) {
        $message = "❌ You cannot delete your own account.";
    } elseif (isset($users[$user_to_delete])) {
        unset($users[$user_to_delete]);
        file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT));
        $message = "✅ User '$user_to_delete' deleted.";
    } else {
        $message = "❌ User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admin Users</title>
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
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
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        form {
            display: inline;
        }

        .delete-btn {
            padding: 6px 10px;
            font-size: 14px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .back {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            color: #3498db;
            font-weight: bold;
        }

        .message {
            text-align: center;
            margin-bottom: 15px;
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Admin Users</h2>

        <?php if ($message): ?>
            <div class="message <?= strpos($message, '❌') !== false ? 'error' : '' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $username => $hash): ?>
                    <tr>
                        <td><?= htmlspecialchars($username) ?></td>
                        <td>
                            <?php if ($username !== $current_user): ?>
                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete <?= $username ?>?');">
                                    <input type="hidden" name="delete_user" value="<?= htmlspecialchars($username) ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            <?php else: ?>
                                <em>Current Admin</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back">Back to Dashboard</a>
    </div>
</body>
</html>
s
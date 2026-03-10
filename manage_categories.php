<?php
// Database connection
$conn = new mysqli("localhost", "root", "@11Jogan", "dns_filtering");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reset all to inactive
    $conn->query("UPDATE categories SET status = 'inactive'");

    // Set selected to active
    if (!empty($_POST['active'])) {
        $active = $_POST['active'];
        foreach ($active as $cat_id) {
            $stmt = $conn->prepare("UPDATE categories SET status = 'active' WHERE id = ?");
            $stmt->bind_param("i", $cat_id);
            $stmt->execute();
        }
    }

    $message = "Settings updated successfully!";
}

// Fetch categories from database
$result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage DNS Filtering</title>
    <style>
        body {
            font-family: Arial;
            background: #eef2f3;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 600px;
            margin: 50px auto;
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .category {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        input[type="submit"], .back-btn {
            background: #007BFF;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            text-decoration: none;
            display: inline-block;
        }
        .back-btn {
            background-color: #6c757d;
            margin-left: 10px;
        }
        .back-btn:hover {
            background-color: #5a6268;
        }
        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>DNS Category Filtering</h2>

    <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

    <form method="post">
        <?php foreach ($categories as $cat): ?>
            <div class="category">
                <label><?= ucfirst(str_replace('_', ' ', htmlspecialchars($cat['name']))) ?></label>
                <input type="checkbox" name="active[]" value="<?= $cat['id'] ?>" <?= $cat['status'] === 'active' ? 'checked' : '' ?>>
            </div>
        <?php endforeach; ?>
        <input type="submit" value="Save Changes">
        <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
    </form>
</div>
</body>
</html>

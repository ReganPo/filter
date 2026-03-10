<?php
// Database connection
$conn = new mysqli("localhost", "root", "@11Jogan", "dns_filtering");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle domain deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM blocked_domains WHERE id = $id");
    $message = "Domain deleted successfully!";
}

// Handle form submission for adding new domain
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['domain']) && isset($_POST['category_id'])) {
    $domain = trim($_POST['domain']);
    $category_id = intval($_POST['category_id']);

    if (!empty($domain)) {
        // Check if the domain already exists
        $check_stmt = $conn->prepare("SELECT id FROM blocked_domains WHERE domain = ?");
        $check_stmt->bind_param("s", $domain);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $message = "Domain already exists!";
            $message_type = "error";
        } else {
            $stmt = $conn->prepare("INSERT INTO blocked_domains (domain, category_id) VALUES (?, ?)");
            $stmt->bind_param("si", $domain, $category_id);
            $stmt->execute();
            $message = "Domain added successfully!";
            $message_type = "success";
        }
    }
}

// Fetch all domains
$domains = $conn->query("
    SELECT blocked_domains.id, blocked_domains.domain, categories.name AS category 
    FROM blocked_domains 
    JOIN categories ON blocked_domains.category_id = categories.id
    ORDER BY blocked_domains.domain ASC
")->fetch_all(MYSQLI_ASSOC);

// Fetch categories for dropdown
$categories = $conn->query("SELECT * FROM categories")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Blocked Domains</title>
    <style>
        body {
            font-family: Arial;
            background: #f3f5f8;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 700px;
            margin: 50px auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        input[type="text"], select {
            padding: 10px;
            font-size: 16px;
            flex: 1;
        }
        input[type="submit"] {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 4px;
            cursor: pointer;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        a.delete-btn {
            color: white;
            background: red;
            padding: 6px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        a.back-btn {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 10px;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 4px;
        }
        .message.success {
            color: green;
            background: #e6ffed;
            border: 1px solid #b2f5c2;
        }
        .message.error {
            color: red;
            background: #ffe6e6;
            border: 1px solid #f5b2b2;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Manage Blocked Domains</h2>

    <?php if (!empty($message)): ?>
        <p class="message <?= $message_type ?? 'success' ?>"><?= $message ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="domain" placeholder="Enter domain to block" required>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= ucfirst($cat['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Add Domain">
    </form>

    <?php if (count($domains) > 0): ?>
        <table>
            <tr>
                <th>Domain</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
            <?php foreach ($domains as $domain): ?>
                <tr>
                    <td><?= htmlspecialchars($domain['domain']) ?></td>
                    <td><?= htmlspecialchars($domain['category']) ?></td>
                    <td><a href="?delete=<?= $domain['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this domain?')">Delete</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No blocked domains yet.</p>
    <?php endif; ?>

    <a href="dashboard.php" class="back-btn">Back to Dashboard</a>
</div>
</body>
</html>

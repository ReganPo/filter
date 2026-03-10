<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$settings_file = "dns_settings.json";
$settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [];

// Handle enabling/disabling DNS filtering
if (isset($_POST['toggle_filtering'])) {
    $settings['filtering_enabled'] = !$settings['filtering_enabled'];
    file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
    header("Location: dns_dashboard.php"); // Reload after action
    exit;
}

// Handle adding a new category
if (isset($_POST['add_category'])) {
    $new_category_name = trim($_POST['new_category']);
    if (!empty($new_category_name) && !isset($settings['categories'][$new_category_name])) {
        $settings['categories'][$new_category_name] = [
            'name' => ucfirst($new_category_name),
            'status' => 'inactive'
        ];
        file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
        header("Location: dns_dashboard.php");
        exit;
    }
}

// Handle changing the category status
if (isset($_POST['change_status'])) {
    $category_name = $_POST['category_name'];
    $new_status = $_POST['new_status'];
    if (isset($settings['categories'][$category_name])) {
        $settings['categories'][$category_name]['status'] = $new_status;
        file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
        header("Location: dns_dashboard.php");
        exit;
    }
}

// Handle deleting a category
if (isset($_POST['delete_category'])) {
    $category_name = $_POST['category_name'];
    if (isset($settings['categories'][$category_name])) {
        unset($settings['categories'][$category_name]);
        file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT));
        header("Location: dns_dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DNS Filtering Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
            background: #ecf0f1;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        button {
            padding: 6px 12px;
            border-radius: 6px;
            border: none;
            background-color: #3498db;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #2980b9;
        }

        .message {
            color: green;
            text-align: center;
            margin-bottom: 20px;
        }

        .error {
            color: red;
        }

        input[type="text"] {
            padding: 10px;
            width: 200px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        .actions {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>DNS Filtering Dashboard</h2>

        <form method="POST" class="actions">
            <button type="submit" name="toggle_filtering">
                <?= $settings['filtering_enabled'] ? "Disable Filtering" : "Enable Filtering" ?>
            </button>
        </form>

        <div class="message">
            <?= $settings['filtering_enabled'] ? "DNS Filtering is Enabled" : "DNS Filtering is Disabled" ?>
        </div>

        <h3>Categories</h3>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($settings['categories'] as $category_name => $category): ?>
                    <tr>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="category_name" value="<?= htmlspecialchars($category_name) ?>">
                                <select name="new_status" onchange="this.form.submit()">
                                    <option value="active" <?= $category['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $category['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                                <input type="hidden" name="change_status" value="1">
                            </form>
                        </td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="category_name" value="<?= htmlspecialchars($category_name) ?>">
                                <button type="submit" name="delete_category" onclick="return confirm('Are you sure you want to delete this category?');">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Add New Category</h3>
        <form method="POST" class="actions">
            <input type="text" name="new_category" placeholder="Category Name" required>
            <button type="submit" name="add_category">Add Category</button>
        </form>

        <div class="actions">
            <a href="dashboard.php" style="color: #3498db; text-decoration: none;">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>

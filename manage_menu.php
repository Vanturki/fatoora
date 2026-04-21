<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

// جلب المنتجات من قاعدة البيانات
$sql = "SELECT * FROM menu_items";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Menu - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_menu.php">Menu</a>
    <a href="manage_orders.php">Orders</a>
    <a href="manage_users.php">Users</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-container">
    <h2>Menu Items</h2>
    <a href="add_menu_item.php" class="btn">+ Add New Item</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Meal Type</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td> <!-- تم التعديل هنا -->
            <td>
                <a href="edit_menu_item.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_menu_item.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

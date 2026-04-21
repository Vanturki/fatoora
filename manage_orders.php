<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

// جلب الطلبات من قاعدة البيانات
$sql = "SELECT o.id, o.order_date, o.total_amount, o.order_type, u.username 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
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
    <h2>All Orders</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Date</th>
            <th>Total</th>
            <th>Type</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['username']) ?></td>
            <td><?= $row['order_date'] ?></td>
            <td><?= $row['total_amount'] ?></td>
            <td><?= $row['order_type'] ?></td>
            <td>
                <a href="order_details.php?id=<?= $row['id'] ?>">Details</a> |
                <a href="delete_order.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this order?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

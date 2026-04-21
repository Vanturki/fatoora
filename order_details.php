<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// جلب بيانات الطلب
$order_query = "SELECT o.*, u.username FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_result = $stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    echo "Order not found.";
    exit();
}

// جلب عناصر الطلب
$items_query = "SELECT oi.quantity, oi.price, m.name 
                FROM order_items oi 
                JOIN menu_items m ON oi.menu_item_id = m.id 
                WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_orders.php">Back to Orders</a>
</div>

<div class="main-container">
    <h2>Order Details - ID #<?= $order['id'] ?></h2>
    <p><strong>User:</strong> <?= htmlspecialchars($order['username']) ?></p>
    <p><strong>Date:</strong> <?= $order['order_date'] ?></p>
    <p><strong>Order Type:</strong> <?= $order['order_type'] ?></p>
    <p><strong>Total:</strong> <?= $order['total_amount'] ?></p>

    <h3>Items</h3>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Item</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
        <?php while ($item = $items_result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= $item['quantity'] ?></td>
            <td><?= $item['price'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

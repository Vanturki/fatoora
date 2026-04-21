<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['order_id'])) {
    die("Order ID is missing.");
}

$order_id = intval($_GET['order_id']);
$message = "";

// التحقق هل الطلب موجود ولم يتم دفعه بعد
$order_check_sql = "SELECT total_amount, status FROM orders WHERE id = ? AND user_id = ?";
$order_check_stmt = $conn->prepare($order_check_sql);
$order_check_stmt->bind_param("ii", $order_id, $_SESSION["user_id"]);
$order_check_stmt->execute();
$order_result = $order_check_stmt->get_result();
$order = $order_result->fetch_assoc();

if (!$order) {
    die("Invalid order or not authorized.");
}

// إذا الطلب مدفوع مسبقًا
if ($order['status'] === 'confirmed') {
    die("Order already paid.");
}

$total_amount = $order['total_amount'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['payment_method'])) {
    $payment_method = $_POST['payment_method'];

    // إضافة الدفع
    $payment_sql = "INSERT INTO payments (order_id, amount, payment_method, payment_date) VALUES (?, ?, ?, NOW())";
    $pay_stmt = $conn->prepare($payment_sql);
    $pay_stmt->bind_param("ids", $order_id, $total_amount, $payment_method);

    if ($pay_stmt->execute()) {
        // تحديث حالة الطلب إلى مؤكد
        $update_order_sql = "UPDATE orders SET status = 'confirmed' WHERE id = ?";
        $update_stmt = $conn->prepare($update_order_sql);
        $update_stmt->bind_param("i", $order_id);
        $update_stmt->execute();

        header("Location: invoice.php?order_id=" . $order_id);
        exit();
    } else {
        $message = "Error processing payment: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="payment.css">
</head>
<body>

<div class="navbar">
    <a href="home.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h1>Confirm Payment</h1>

    <?php if (!empty($message)): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <p><strong>Order ID:</strong> <?= $order_id ?></p>
        <p><strong>Total Amount:</strong> <?= number_format($total_amount, 2) ?> SAR</p>

        <label for="payment_method">Select Payment Method:</label>
        <select name="payment_method" id="payment_method" required>
            <option value="cash">Cash</option>
            <option value="card">Credit Card</option>
        </select>

        <div class="card-options" id="card_options">
            <img src="img/Visa.png" alt="Visa">
            <img src="img/Mada.png" alt="Mada">
            <img src="img/Mastercard.png" alt="Mastercard">
        </div>

        <button type="submit">Confirm Payment</button>
    </form>
</div>

<script src="payment.js"></script>

</body>
</html>

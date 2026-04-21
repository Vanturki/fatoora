<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$lang_code = $_SESSION['lang'];
include "lang_{$lang_code}.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION["user_id"]);

$lastOrderQuery = "SELECT id, order_date, total_amount, order_type FROM orders WHERE user_id = ? ORDER BY id DESC LIMIT 1";
$orderStmt = $conn->prepare($lastOrderQuery);
$orderStmt->bind_param("i", $user_id);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();
if ($orderResult->num_rows === 0) {
    die("<h2 style='color:red; text-align:center;'>{$lang["invoice_not_found"]}</h2>");
}
$order = $orderResult->fetch_assoc();
$order_id = $order['id'];

$sql = "SELECT oi.quantity, oi.price, oi.meal_type, m.name, p.payment_method
        FROM order_items oi
        JOIN menu_items m ON oi.menu_item_id = m.id
        LEFT JOIN payments p ON p.order_id = oi.order_id
        WHERE oi.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

$order_items = [];
$payment_method = "cash";
while ($row = $result->fetch_assoc()) {
    $order_items[] = $row;
    if (!empty($row['payment_method'])) {
        $payment_method = $row['payment_method'];
    }
}

$orderTypeMap = [
    'محلي' => $lang['dine_in'] ?? 'Dine-in',
    'خارجي' => $lang['takeaway'] ?? 'Takeaway',
    'توصيل' => $lang['delivery'] ?? 'Delivery'
];
$order_type_display = $orderTypeMap[$order['order_type']] ?? $order['order_type'];

$paymentMethodMap = [
    'cash' => $lang['payment_cash'] ?? 'Cash',
    'card' => $lang['payment_card'] ?? 'Card',
    'mada' => $lang['payment_mada'] ?? 'Mada'
];
$payment_display = $paymentMethodMap[$payment_method] ?? $payment_method;
?>

<!DOCTYPE html>
<html lang="<?= $lang_code ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $lang["invoice_title"] ?? "Invoice" ?> - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="invoice.css">
</head>
<body>

<div class="navbar">
    <a href="home.php"><?= $lang["home"] ?? "Home" ?></a>
    <a href="menu.php"><?= $lang["menu"] ?? "Menu" ?></a>
    <a href="add_order.php"><?= $lang["add_order"] ?? "Add Order" ?></a>
    <a href="logout.php"><?= $lang["logout"] ?? "Logout" ?></a>
</div>

<div class="invoice-box">
    <h2><?= $lang["invoice_title"] ?? "Purchase Invoice" ?></h2>

    <div class="invoice-info">
        <p><strong><?= $lang["invoice_number"] ?? "Order ID" ?>:</strong> <?= $order_id ?></p>
        <p><strong><?= $lang["invoice_date"] ?? "Order Date" ?>:</strong> <?= $order['order_date'] ?></p>
        <p><strong><?= $lang["order_type"] ?? "Order Type" ?>:</strong> <?= $order_type_display ?></p>
        <p><strong><?= $lang["payment_method"] ?? "Payment Method" ?>:</strong> <?= $payment_display ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th><?= $lang["invoice_item"] ?? "Item" ?></th>
                <th><?= $lang["meal_type"] ?? "Type" ?></th>
                <th><?= $lang["invoice_qty"] ?? "Qty" ?></th>
                <th><?= $lang["invoice_price"] ?? "Price" ?></th>
                <th><?= $lang["invoice_total"] ?? "Total" ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grand_total = 0;
            foreach ($order_items as $item):
                $total = $item['quantity'] * $item['price'];
                $grand_total += $total;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['meal_type'] === 'meal' ? ($lang['meal'] ?? 'Meal') : ($lang['sandwich'] ?? 'Sandwich') ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price'], 2) ?> SAR</td>
                <td><?= number_format($total, 2) ?> SAR</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="total"><strong><?= $lang["invoice_grand_total"] ?? "Grand Total" ?>:</strong></td>
                <td class="total"><strong><?= number_format($grand_total, 2) ?> SAR</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="actions">
        <button onclick="window.print()" class="print-btn">🖨️ <?= $lang["invoice_print"] ?? "Print Invoice" ?></button>
    </div>
</div>

<script src="invoice.js"></script>
</body>
</html>

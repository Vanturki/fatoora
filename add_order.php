<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$lang_code = $_SESSION['lang'];
include "lang_{$lang_code}.php";

$message = "";
$order_id = null;
$user_id = intval($_SESSION["user_id"]);

$sql = "SELECT id, name FROM menu_items ORDER BY id DESC";
$items_result = $conn->query($sql);
$menu_items = [];
while ($row = $items_result->fetch_assoc()) {
    $menu_items[$row['id']] = $row['name'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['orders']) && is_array($_POST['orders'])) {
    $status = "pending";
    $order_type = $_POST['order_type'] ?? 'محلي';
    $total_amount = 0;

    foreach ($_POST['orders'] as $order) {
        $item_id = intval($order['item_id']);
        $qty = intval($order['quantity']);
        $price = isset($order['price']) ? floatval($order['price']) : 0;
        if ($qty <= 0) continue;

        $total_amount += $price * $qty;
    }

    if ($total_amount > 0) {
        $order_sql = "INSERT INTO orders (user_id, order_date, total_amount, status, order_type)
                      VALUES (?, NOW(), ?, ?, ?)";
        $stmt = $conn->prepare($order_sql);
        $stmt->bind_param("idss", $user_id, $total_amount, $status, $order_type);

        if ($stmt->execute()) {
            $order_id = $stmt->insert_id;
            $insert_item = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price, meal_type)
                                           VALUES (?, ?, ?, ?, ?)");

            foreach ($_POST['orders'] as $order) {
                $item_id = intval($order['item_id']);
                $qty = intval($order['quantity']);
                $price = isset($order['price']) ? floatval($order['price']) : 0;
                $meal_type = $order['meal_type'] ?? 'sandwich';
                if ($qty <= 0) continue;

                $insert_item->bind_param("iiids", $order_id, $item_id, $qty, $price, $meal_type);
                $insert_item->execute();
            }

            $message = "✅ " . ($lang["order_success"] ?? "Order placed successfully!");
        } else {
            $message = "❌ Error creating order.";
        }
    } else {
        $message = "❌ No items selected.";
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang_code ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $lang["add_order_title"] ?? "Add Order" ?> - Fatoora</title>
    <link rel="stylesheet" href="add_order.css">
</head>
<body>
<div class="container">
    <h1><?= $lang["add_order"] ?? "Add Order" ?></h1>

    <?php if (!empty($message)): ?>
        <div class="message success"><?= htmlspecialchars($message) ?></div>
        <?php if ($order_id): ?>
            <div class="summary">
                <h3><?= $lang['order_summary'] ?? 'Order Summary' ?></h3>
                <ul>
                    <?php
                    $grand_total = 0;
                    foreach ($_POST['orders'] as $order):
                        if (intval($order['quantity']) > 0):
                            $item_name = $menu_items[$order['item_id']] ?? '---';
                            $price = floatval($order['price']);
                            $qty = intval($order['quantity']);
                            $meal_type = $order['meal_type'] ?? 'sandwich';
                            $line_total = $price * $qty;
                            $grand_total += $line_total;
                    ?>
                        <li>
                            <?= $qty ?> × <?= htmlspecialchars($item_name) ?>
                            (<?= htmlspecialchars($meal_type) ?>) — <?= number_format($line_total, 2) ?> SAR
                        </li>
                    <?php endif; endforeach; ?>
                </ul>
                <hr>
                <p class="total">
                    <?= $lang['total'] ?? 'Total' ?>: <?= number_format($grand_total, 2) ?> SAR
                </p>
            </div>

            <form action="payment.php" method="GET">
                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                <button type="submit" class="payment-btn">
                    <?= $lang['go_to_payment'] ?? 'Proceed to Payment' ?>
                </button>
            </form>

        <?php else: ?>
            <a href="menu.php" class="payment-btn">
                <?= $lang['go_back'] ?? 'Go Back to Menu' ?>
            </a>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (!$order_id): ?>
    <form method="POST">
        <div id="orderList">
            <?php if (!empty($_POST['orders'])): ?>
                <?php foreach ($_POST['orders'] as $index => $order): ?>
                    <?php if (intval($order['quantity']) > 0): ?>
                        <div class="order-row">
                            <select name="orders[<?= $index ?>][item_id]" required>
                                <?php foreach ($menu_items as $id => $name): ?>
                                    <option value="<?= $id ?>" <?= $id == $order['item_id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="orders[<?= $index ?>][quantity]" min="1" value="<?= htmlspecialchars($order['quantity']) ?>" required>
                            <select name="orders[<?= $index ?>][meal_type]">
                                <option value="sandwich" <?= $order['meal_type'] == 'sandwich' ? 'selected' : '' ?>>Sandwich</option>
                                <option value="meal" <?= $order['meal_type'] == 'meal' ? 'selected' : '' ?>>Meal</option>
                            </select>
                            <input type="hidden" name="orders[<?= $index ?>][price]" value="<?= isset($order['price']) ? htmlspecialchars($order['price']) : '0' ?>">
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <label><?= $lang["order_type"] ?? "Order Type:" ?></label>
        <select name="order_type" required>
        <option value="محلي"><?= $lang['order_local'] ?></option>
<option value="خارجي"><?= $lang['order_external'] ?></option>
<option value="توصيل"><?= $lang['order_delivery'] ?></option>

        </select>

        <br><br>
        <button type="submit" class="payment-btn">
            <?= $lang['place_order_btn'] ?? 'Place Order' ?>
        </button>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
<script src="add_order.js"></script>
<script src="menu.js"></script>
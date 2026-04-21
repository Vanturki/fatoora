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

$user_id = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT username, email, phone, business_name, commercial_number FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_user = $stmt->get_result();
$user = $result_user->fetch_assoc();

$sql = "SELECT * FROM menu_items";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="<?= $lang_code ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $lang['menu'] ?> - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="menu.css?v=<?= time() ?>">
</head>
<body onload="document.body.style.opacity='1'">

<div class="navbar-wrapper">
    <div class="navbar">
        <div class="nav-links">
            <a href="home.php"><?= $lang['home'] ?></a>
            <?php if (isset($_SESSION["user_id"])): ?>
                <a href="logout.php"><?= $lang['logout'] ?></a>
            <?php else: ?>
                <a href="login.php"><?= $lang['login'] ?></a>
                <a href="register.php"><?= $lang['register'] ?></a>
            <?php endif; ?>
        </div>
        <div class="profile-picture-fixed">
            <a href="profile.php" title="<?= $lang['profile'] ?>">
                <!-- SVG أيقونة بروفايل -->
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#1e52b4" width="26" height="26">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 4-6 8-6s8 2 8 6" />
                    <circle cx="12" cy="12" r="11" fill="none" stroke="white" stroke-width="2" />
                </svg>
            </a>
        </div>
    </div>
</div>

<div class="container">
    <h1><?= $lang['menu_title'] ?> 🍽️</h1>

    <form action="add_order.php" method="POST">
        <div class="menu-container">
            <?php if ($result->num_rows > 0): ?>
                <?php $index = 0; ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="menu-card"
                         data-base-price="<?= $row['price'] ?>"
                         data-extra-price="5.00">

                        <input type="hidden" name="orders[<?= $index ?>][price]"
                               value="<?= strtolower($row['category']) === 'burger' ? ($row['price'] + 5.00) : $row['price'] ?>"
                               class="price-input">

                        <?php if (!empty($row['image'])): ?>
                            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($row['name']) ?></h3>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <p><?= $lang['menu_price'] ?>: <?= number_format($row['price'], 2) ?> SAR</p>
                        <p><?= $lang['menu_category'] ?>: <?= ucfirst($row['category']) ?></p>
                        <p><?= $lang['menu_calories'] ?? 'Calories' ?>: <?= htmlspecialchars($row['calories']) ?> kcal</p>

                        <input type="hidden" name="orders[<?= $index ?>][item_id]" value="<?= $row['id'] ?>">

                        <?php if (strtolower($row['category']) === 'burger'): ?>
                            <div class="meal-type">
                                <label>
                                    <?= $lang['sandwich'] ?>
                                    <input type="radio" name="orders[<?= $index ?>][meal_type]" value="sandwich" checked>
                                </label>
                                <label>
                                    <?= $lang['meal'] ?>
                                    <input type="radio" name="orders[<?= $index ?>][meal_type]" value="meal">
                                </label>
                            </div>
                        <?php endif; ?>

                        <div class="quantity-box">
    <button class="qty-btn minus">-</button>
    <input type="number" class="qty-input" name="orders[<?= $index ?>][quantity]" min="0" value="0">
    <button class="qty-btn plus">+</button>
</div>

                    </div>
                    <?php $index++; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <p><?= $lang['menu_empty'] ?></p>
            <?php endif; ?>
        </div>

        <label><?= $lang["order_type"] ?? "Order Type:" ?></label>
        <select name="order_type" required>
            <option value="محلي"><?= $lang['order_local'] ?? 'محلي' ?></option>
            <option value="خارجي"><?= $lang['order_external'] ?? 'خارجي' ?></option>
            <option value="توصيل"><?= $lang['order_delivery'] ?? 'توصيل' ?></option>
        </select>

        <button type="submit" class="btn-order" formaction="add_order.php">🛒 <?= $lang['place_order_btn'] ?></button>
    </form>
</div>

<script src="menu.js"></script>
</body>
</html>

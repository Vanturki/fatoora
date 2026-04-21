<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_menu.php");
    exit();
}

$id = intval($_GET['id']);

// جلب البيانات القديمة
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();

if (!$item) {
    header("Location: manage_menu.php");
    exit();
}

// عند الضغط على حفظ
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $meal_type = $_POST["meal_type"];

    $stmt = $conn->prepare("UPDATE menu_items SET name = ?, price = ?, meal_type = ? WHERE id = ?");
    $stmt->bind_param("sdsi", $name, $price, $meal_type, $id);
    $stmt->execute();

    header("Location: manage_menu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_menu.php">Menu</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-container">
    <h2>Edit Menu Item</h2>
    <form method="POST" action="">
        <label>Item Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required><br><br>

        <label>Meal Type:</label><br>
        <select name="meal_type" required>
            <option value="Burger" <?= $item['meal_type'] == 'Burger' ? 'selected' : '' ?>>Burger</option>
            <option value="Sandwich" <?= $item['meal_type'] == 'Sandwich' ? 'selected' : '' ?>>Sandwich</option>
            <option value="Drink" <?= $item['meal_type'] == 'Drink' ? 'selected' : '' ?>>Drink</option>
            <option value="Combo" <?= $item['meal_type'] == 'Combo' ? 'selected' : '' ?>>Combo</option>
        </select><br><br>

        <input type="submit" value="Save Changes">
    </form>
</div>

</body>
</html>

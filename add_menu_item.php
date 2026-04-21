<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $meal_type = $_POST["meal_type"];

    $stmt = $conn->prepare("INSERT INTO menu_items (name, price, meal_type) VALUES (?, ?, ?)");
    $stmt->bind_param("sds", $name, $price, $meal_type);
    $stmt->execute();

    header("Location: manage_menu.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="navbar">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_menu.php">Menu</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-container">
    <h2>Add New Menu Item</h2>
    <form method="POST" action="">
        <label>Item Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" required><br><br>

        <label>Meal Type:</label><br>
        <select name="meal_type" required>
            <option value="Burger">Burger</option>
            <option value="Sandwich">Sandwich</option>
            <option value="Drink">Drink</option>
            <option value="Combo">Combo</option>
        </select><br><br>

        <input type="submit" value="Add Item">
    </form>
</div>

</body>
</html>

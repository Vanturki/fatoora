<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$query = "SELECT username, email, phone, business_name, commercial_number FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="profile.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">FATOORA</div>
    <div class="links">
        <a href="home.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</nav>

<div class="main-container">
    <div class="profile-card">
        <div class="profile-image-wrapper">
            <img src="img/profile.png" class="profile-pic" alt="Profile Picture">
        </div>
        <div class="profile-section">
            <h1>Welcome, <?= htmlspecialchars($user['username']) ?></h1>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone']) ?></p>
            <p><strong>Business Name:</strong> <?= htmlspecialchars($user['business_name']) ?></p>
            <p><strong>CR Number:</strong> <?= htmlspecialchars($user['commercial_number']) ?></p>
            <a href="edit_profile.php" class="edit-btn">Edit Profile</a>
        </div>
    </div>
</div>

</body>
</html>

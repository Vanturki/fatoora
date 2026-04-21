<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db_connect.php';

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$langCode = $_SESSION['lang'];
include "lang_{$langCode}.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // تحقق باستخدام trim لإزالة أي فراغ
            if (password_verify($password, trim($user["password"]))) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["role"] = $user["role"];

                if ($user["role"] === "admin") {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: menu.php");
                }
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "Email not found.";
        }

        $stmt->close();
    } else {
        $message = "Query error: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="<?= $langCode ?>">
<head>
    <meta charset="UTF-8">
    <title>Login - Fatoora</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST" action="">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button class="btn" type="submit">Sign In</button>

    <?php if (!empty($message)): ?>
        <div class="message" style="color:red; margin-top:10px;"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div style="margin-top: 20px; text-align: center;">
        <span style="color: #555; font-size: 14px;">Are you an admin?</span><br>
        <a href="login.php" style="color: #1e52b4; font-weight: bold; font-size: 14px;">Login with your admin email</a>
    </div>
</form>

</body>
</html>

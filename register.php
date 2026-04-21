<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$langCode = $_SESSION['lang'];
include "lang_{$langCode}.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $phone = $_POST["phone"];
    $business_name = $_POST["business_name"];
    $commercial_number = $_POST["commercial_number"];
    $role = "customer";

    if ($password !== $confirm_password) {
        $message = $lang['password_mismatch'] ?? "تأكيد كلمة المرور غير مطابق.";
    } else {
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        if ($checkEmail->num_rows > 0) {
            $message = $lang['email_exists'] ?? "Email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, email, password, phone, business_name, commercial_number, role)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $username, $email, $hashedPassword, $phone, $business_name, $commercial_number, $role);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = $lang['error'] . $conn->error;
            }
            $stmt->close();
        }
        $checkEmail->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="<?= $langCode ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['register_title'] ?> - Fatoora</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>

<div class="form-container">
    <h2><?= $lang['register_title'] ?></h2>

    <form method="POST" action="">
        <input type="text" name="username" placeholder="<?= $lang['username'] ?>" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
        <input type="email" name="email" placeholder="<?= $lang['email'] ?>" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        <input type="password" name="password" placeholder="<?= $lang['password'] ?>" required>
        <input type="password" name="confirm_password" placeholder="<?= $lang['password_confirm'] ?? $lang['password'] . ' (تأكيد)' ?>" required>
        <input type="text" name="phone" placeholder="<?= $lang['phone'] ?>" pattern="^\+966\d{8,9}$" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
        <input type="text" name="business_name" placeholder="<?= $lang['business'] ?>" value="<?= htmlspecialchars($_POST['business_name'] ?? '') ?>" required>
        <input type="text" name="commercial_number" placeholder="<?= $lang['cr'] ?>" value="<?= htmlspecialchars($_POST['commercial_number'] ?? '') ?>" required>
        <button class="btn" type="submit"><?= $lang['register_btn'] ?></button>

        <div class="login-link">
            <?= $langCode === 'ar' ? 'لديك حساب بالفعل؟' : 'Already have an account?' ?>
            <a href="login.php"><?= $langCode === 'ar' ? 'تسجيل الدخول' : 'Log In' ?></a>
        </div>
    </form>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
</div>

</body>
</html>

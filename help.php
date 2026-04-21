<?php
session_start();
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$lang_code = $_SESSION['lang'];
include "lang_{$lang_code}.php";
?>
<!DOCTYPE html>
<html lang="<?= $lang_code ?>">
<head>
    <meta charset="UTF-8">
    <title><?= $lang['help_title'] ?? 'Help Section' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="home.php"><?= $lang['home'] ?? 'Home' ?></a>
    <a href="register.php"><?= $lang['register'] ?? 'Register' ?></a>
    <a href="login.php"><?= $lang['login'] ?? 'Login' ?></a>
    <a href="pricing.php"><?= $lang['pricing'] ?? 'Pricing' ?></a>
    <a href="about.php"><?= $lang['about'] ?? 'About' ?></a>
    <a href="contact.php"><?= $lang['contact'] ?? 'Contact' ?></a>
</div>

<div class="container">
    <h1><?= $lang['help_section_title'] ?? 'Help Section' ?></h1>
    <p><?= $lang['help_message'] ?? 'If you need help using Fatoora, please check the user guide or contact support.' ?></p>
</div>
</body>
</html>

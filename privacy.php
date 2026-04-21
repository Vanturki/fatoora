<?php
session_start();

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$langCode = $_SESSION['lang'];
include "lang_{$langCode}.php";
?>

<!DOCTYPE html>
<html lang="<?= $langCode ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['privacy_title'] ?? 'Privacy Policy' ?> - Fatoora</title>
    <link rel="stylesheet" href="privacy.css">
</head>
<body>

<div class="main-container">
    <div class="privacy-container">
        <h1><?= $lang['privacy_title'] ?? 'Privacy Policy' ?></h1>

        <h3><?= $lang['privacy_heading1'] ?? 'Privacy Commitment' ?></h3>
        <p><?= $lang['privacy_text1'] ?? 'We are committed to protecting your privacy. The information you provide is used solely to improve our services and is never shared with third parties without your consent.' ?></p>

        <h3><?= $lang['privacy_heading2'] ?? 'Consent' ?></h3>
        <p><?= $lang['privacy_text2'] ?? 'By using Fatoora, you agree to our privacy policy and practices.' ?></p>

        <a class="back-link" href="home.php"><?= $lang['back_home'] ?? 'Back to Home' ?></a>
    </div>
</div>

<a href="https://wa.me/966555022939" target="_blank" class="whatsapp-link" title="تواصل معنا عبر الواتساب">
    <img src="img/whatsapp.png" alt="WhatsApp" class="whatsapp-icon">
</a>

</body>
</html>
    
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
    <title><?= $lang_code === 'ar' ? 'اتصل بنا' : 'Contact Us' ?> - Fatoora</title>
    <link rel="stylesheet" href="contact.css">
</head>
<body>
<nav class="navbar">
    <div class="logo">FATOORA</div>
    <div class="links">
        <a href="home.php"><?= $lang["home"] ?></a>
        <a href="register.php"><?= $lang["register"] ?></a>
        <a href="login.php"><?= $lang["login"] ?></a>
        <a href="pricing.php"><?= $lang["pricing"] ?></a>
        <a href="about.php"><?= $lang["about"] ?></a>
    </div>
    <div class="language-switch">
        <form method="post" action="set_language.php">
            <button type="submit" name="lang" value="en">
                <img src="img/FlagUK.png" alt="English"> English
            </button>
            <button type="submit" name="lang" value="ar">
                <img src="img/saudiflag.jpg" alt="العربية"> العربية
            </button>
        </form>
    </div>
</nav>
<div class="main-container">
    <div class="contact-container">
        <!-- القسم الأيسر للصورة -->
        <div class="contact-image">
            <img src="img/support.jpg" alt="Support Team">
        </div>

        <!-- القسم الأيمن للمحتوى -->
        <div class="contact-details">
            <h1><?= $lang_code === 'ar' ? 'تواصل مع فريق فاتورة' : 'Contact Fatoora Team' ?></h1>
            <p class="description">
                <?= $lang_code === 'ar' 
                    ? 'نحن هنا لمساعدتك. لا تتردد في التواصل معنا عبر الطرق التالية:' 
                    : 'We are here to help you. Feel free to contact us through the following ways:' ?>
            </p>

            <div class="contact-info">
                <div>📧 <strong>Email:</strong> <a href="mailto:support@fatoora.com">support@fatoora.com</a></div>
                <div>📞 <strong>Phone:</strong> <a href="tel:+966555022939">+966555022939</a></div>
                <div>📍 <?= $lang_code === 'ar' ? 'المملكة العربية السعودية' : 'Saudi Arabia' ?></div>
            </div>

            <a href="home.php" class="back-link">
                <?= $lang_code === 'ar' ? 'العودة إلى الرئيسية' : 'Back to Home' ?>
            </a>
        </div>
    </div>
</div>

<!-- زر الواتساب العائم -->
<a href="https://wa.me/966555022939" class="whatsapp-link" target="_blank" title="WhatsApp">
    <img src="img/whatsapp.png" alt="WhatsApp" class="whatsapp-icon">
</a>

</body>
</html>

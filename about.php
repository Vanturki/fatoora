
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang["about_title"] ?> - Fatoora</title>
    <link rel="stylesheet" href="about.css">
</head>
<body>

<div class="top-bar">
    🎉 <?= $lang_code === 'ar' ? 'أهلاً بك في نظام فاتورة! سجل اليوم وابدأ إدارة مطعمك باحتراف' : 'Welcome to Fatoora! Sign up today and manage your restaurant like a pro!' ?>
</div>

<div class="info-bar">
    📞 +966555022939 | <?= $lang_code === 'ar' ? 'المملكة العربية السعودية' : 'Saudi Arabia' ?>
</div>

<div class="navbar">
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
        <button type="submit" name="lang" value="en" class="lang-btn">
            <img src="img/FlagUK.png" alt="English"> <span>English</span>
        </button>
        <button type="submit" name="lang" value="ar" class="lang-btn">
            <img src="img/saudiflag.jpg" alt="العربية"> <span>العربية</span>
        </button>
    </form>
</div>

</div>

<main class="main-container">
    <div class="about-container">
        <h1><?= $lang["about_title"] ?></h1>
        <p><?= $lang["about_description"] ?></p>
        <p><?= $lang["about_mission"] ?></p>
        <p><?= $lang["about_vision"] ?></p>
        <p><?= $lang["about_year"] ?></p>

        <div class="quote">
            "<?= $lang["about_quote"] ?>"
        </div>

        <a href="home.php" class="btn-home">
            <?= $lang_code === 'ar' ? 'العودة للرئيسية' : 'Back to Home' ?>
        </a>
    </div>
</main>

<a href="https://wa.me/966555022939" target="_blank" class="whatsapp-link" title="تواصل معنا على واتساب">
    <img src="img/whatsapp.png" alt="WhatsApp" class="whatsapp-icon">
</a>

<footer>
    <div class="footer-content">

        <div class="footer-payments">
            <img src="img/payment-methods.png" alt="Payment Methods" class="payment">
        </div>

        <div class="footer-social-label">
            <?= $lang_code === 'ar' ? 'تواصل معنا عبر وسائل التواصل الاجتماعي:' : 'Connect with us on social media:' ?>
        </div>

        <div class="social-icons">
            <a href="https://x.com" target="_blank">
                <img src="img/X.png" alt="X">
            </a>
            <a href="https://www.instagram.com" target="_blank">
                <img src="img/Instagram.jpg" alt="Instagram">
            </a>
            <a href="https://www.facebook.com" target="_blank">
                <img src="img/Facebook.png" alt="Facebook">
            </a>
            <a href="https://wa.me/966555022939" target="_blank">
                <img src="img/whatsapp.png" alt="WhatsApp">
            </a>
        </div>

        <div class="footer-links">
            <a href="about.php"><?= $lang_code === 'ar' ? 'عن النظام' : 'About' ?></a> |
            <a href="privacy.php"><?= $lang_code === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' ?></a> |
            <a href="contact.php"><?= $lang_code === 'ar' ? 'اتصل بنا' : 'Contact Us' ?></a> |
            <a href="terms.php"><?= $lang_code === 'ar' ? 'الشروط والأحكام' : 'Terms and Conditions' ?></a> |
            <a href="help.php"><?= $lang_code === 'ar' ? 'قسم المساعدة' : 'Help Section' ?></a> | 
        </div>

        <div class="copyright">
            Fatoora&copy; <?= date('Y') ?>. <?= $lang_code === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' ?>
        </div>

    </div>
</footer>

<script src="about.js"></script>
</body>
</html>

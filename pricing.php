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
  <title><?= $lang['pricing'] ?> - Fatoora</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="pricing.css">
</head>
<body>

<div class="navbar">
  <a href="home.php"><?= $lang['home'] ?></a>
  <a href="register.php"><?= $lang['register'] ?></a>
  <a href="login.php"><?= $lang['login'] ?></a>
  <a href="about.php"><?= $lang['about'] ?></a>
  <a href="pricing.php"><?= $lang['pricing'] ?></a>
</div>

<div class="alert">
  🏱 <?= $lang_code === 'ar' ? 'عرض خاص: وفر 20% عند الاشتراك قبل نهاية الشهر!' : 'Special offer: Save 20% if you subscribe before the end of the month!' ?>
</div>

<div class="pricing-container">
  <h1 class="pricing-title"><?= $lang['pricing_title'] ?></h1>
  <p class="pricing-subtitle"><?= $lang['pricing_subtitle'] ?></p>

  <div class="plans">
    <div class="plan">
      <h3><?= $lang['plan_starter'] ?></h3>
      <p class="price">209 <?= $lang['sar'] ?? 'SAR' ?> / <?= $lang['per_year'] ?></p>
      <p><?= $lang['plan_starter_desc'] ?></p>
      <ul class="features">
        <li>✔ <?= $lang_code === 'ar' ? 'تقارير مبيعات' : 'Sales Reports' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'عدد محدود من الطلبات' : 'Limited Orders' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'دعم عبر البريد الإلكتروني' : 'Email Support' ?></li>
      </ul>
      <a href="register.php" class="btn"><?= $lang['subscribe_btn'] ?></a>
    </div>

    <div class="plan popular">
      <div class="badge">🔥 <?= $lang_code === 'ar' ? 'الأكثر شيوعًا' : 'Most Popular' ?></div>
      <h3><?= $lang['plan_basic'] ?></h3>
      <p class="price">417 <?= $lang['sar'] ?? 'SAR' ?> / <?= $lang['per_year'] ?></p>
      <p><?= $lang['plan_basic_desc'] ?></p>
      <ul class="features">
        <li>✔ <?= $lang_code === 'ar' ? 'كل ميزات البداية' : 'All Starter Features' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'طلبات غير محدودة' : 'Unlimited Orders' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'دعم عبر الهاتف' : 'Phone Support' ?></li>
      </ul>
      <a href="register.php" class="btn"><?= $lang['subscribe_btn'] ?></a>
    </div>

    <div class="plan">
      <h3><?= $lang['plan_advanced'] ?></h3>
      <p class="price">709 <?= $lang['sar'] ?? 'SAR' ?> / <?= $lang['per_year'] ?></p>
      <p><?= $lang['plan_advanced_desc'] ?></p>
      <ul class="features">
        <li>✔ <?= $lang_code === 'ar' ? 'كل ميزات الأساسية' : 'All Basic Features' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'دعم مميز 24/7' : '24/7 Premium Support' ?></li>
        <li>✔ <?= $lang_code === 'ar' ? 'تدريب شخصي' : 'Personal Training' ?></li>
      </ul>
      <a href="register.php" class="btn"><?= $lang['subscribe_btn'] ?></a>
    </div>
  </div>
</div>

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

<!-- ✅ زر الواتساب -->
<a href="https://wa.me/966555022939" target="_blank" class="whatsapp-link" title="تواصل معنا على واتساب">
    <img src="img/whatsapp.png" alt="WhatsApp" class="whatsapp-icon">
</a>

<!-- ✅ ربط ملف JavaScript -->
<script src="pricing.js"></script>
</body>
</html>

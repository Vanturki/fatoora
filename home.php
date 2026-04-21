<?php
session_start();
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$langCode = $_SESSION['lang'];
include "lang_{$langCode}.php";

// الاتصال بقاعدة البيانات
$conn = new mysqli("127.0.0.1", "root", "", "fatoora", 3308);
$testimonials = [];

if (!$conn->connect_error) {
    $result = $conn->query("SELECT name, message, rating FROM testimonials ORDER BY id DESC");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $testimonials[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $langCode ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fatoora - Home</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>

<!-- الشريط العلوي -->
<div class="top-bar">
    🎉 <?= $langCode === 'ar' ? 'أهلاً بك في نظام فاتورة! سجل اليوم وابدأ إدارة مطعمك باحتراف' : 'Welcome to Fatoora! Sign up today and manage your restaurant like a pro!' ?>
</div>

<!-- معلومات التواصل -->
<div class="info-bar">
    📞 +966555022939 | <?= $langCode === 'ar' ? 'المملكة العربية السعودية' : 'Saudi Arabia' ?>
</div>

<!-- القائمة -->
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
        <!-- زر الوضع الداكن -->
        <button onclick="toggleDarkMode()" title="Toggle Dark Mode" style="background: none; border: none; font-size: 22px; color: white; cursor: pointer;">🌓</button>
    </div>
</nav>

<main class="main-container">

    <!-- المميزات -->
    <section class="features">
        <h2><?= $langCode === 'ar' ? 'مميزات فاتورة' : 'Why Fatoora?' ?></h2>
        <div class="features-grid">
            <div class="feature-item"><?= $lang["why1"] ?></div>
            <div class="feature-item"><?= $lang["why2"] ?></div>
            <div class="feature-item"><?= $lang["why3"] ?></div>
            <div class="feature-item"><?= $lang["why4"] ?></div>
            <div class="feature-item"><?= $lang["why5"] ?></div>
        </div>
    </section>

    <!-- الإحصائيات -->
    <section class="statistics">
        <h2><?= $langCode === 'ar' ? 'ثقتكم بنا' : 'Your Trust in Us' ?></h2>
        <p id="counter" data-lang="<?= $langCode ?>">+0 <?= $langCode === 'ar' ? 'طلب تمت معالجته' : 'Orders Processed' ?></p>
    </section>

    <!-- آراء العملاء -->
    <section class="testimonials">
        <h2><?= $langCode === 'ar' ? 'آراء العملاء' : 'Customer Testimonials' ?></h2>
        <div class="testimonial-slider-wrapper">
            <button class="arrow left" id="prevBtn">❮</button>
            <div class="testimonial-slider">
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $index => $testimonial): ?>
                        <div class="testimonial <?= $index === 0 ? 'active' : '' ?>">
                            <p><?= htmlspecialchars($testimonial['message']) ?></p>
                            <div class="stars">
                                <?php for ($i = 0; $i < intval($testimonial['rating']); $i++): ?>⭐<?php endfor; ?>
                            </div>
                            <span><?= htmlspecialchars($testimonial['name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="testimonial active">
                        <p><?= $langCode === 'ar' ? 'لا توجد آراء حالياً' : 'No testimonials yet.' ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <button class="arrow right" id="nextBtn">❯</button>
        </div>
    </section>

    <!-- إضافة رأي -->
    <section class="add-testimonial">
        <h3><?= $langCode === 'ar' ? 'أضف رأيك' : 'Add Your Testimonial' ?></h3>
        <form action="add_testimonial.php" method="POST">
            <input type="text" name="name" placeholder="<?= $langCode === 'ar' ? 'اسمك' : 'Your Name' ?>" required>
            <textarea name="message" placeholder="<?= $langCode === 'ar' ? 'رأيك' : 'Your Message' ?>" required></textarea>
            <div class="star-rating">
                <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
            </div>
            <button type="submit"><?= $langCode === 'ar' ? 'إرسال' : 'Submit' ?></button>
        </form>
    </section>

</main>

<!-- زر واتساب -->
<a href="https://wa.me/966555022939" target="_blank" class="whatsapp-link" title="تواصل معنا على واتساب">
    <img src="img/whatsapp.png" alt="WhatsApp" class="whatsapp-icon">
</a>

<!-- الفوتر -->
<footer>
    <div class="footer-content">
        <div class="footer-payments">
            <img src="img/payment-methods.png" alt="Payment Methods" class="payment">
        </div>
        <div class="footer-social">
            <p><?= $langCode === 'ar' ? 'تابعنا على وسائل التواصل الاجتماعي' : 'Follow us on social media' ?></p>
            <div class="social-icons">
                <a href="https://x.com" target="_blank"><img src="img/X.png" alt="X"></a>
                <a href="https://www.instagram.com" target="_blank"><img src="img/Instagram.jpg" alt="Instagram"></a>
                <a href="https://www.facebook.com" target="_blank"><img src="img/Facebook.png" alt="Facebook"></a>
                <a href="https://wa.me/966555022939" target="_blank"><img src="img/whatsapp.png" alt="WhatsApp"></a>
            </div>
        </div>
        <div class="footer-links">
            <a href="about.php"><?= $langCode === 'ar' ? 'عن النظام' : 'About' ?></a> |
            <a href="privacy.php"><?= $langCode === 'ar' ? 'سياسة الخصوصية' : 'Privacy Policy' ?></a> |
            <a href="contact.php"><?= $langCode === 'ar' ? 'اتصل بنا' : 'Contact Us' ?></a> |
            <a href="help.php"><?= $langCode === 'ar' ? 'قسم المساعدة' : 'Help Section' ?></a> |
            <a href="terms.php"><?= $langCode === 'ar' ? 'الشروط والأحكام' : 'Terms and Conditions' ?></a> |
            <a href="support.php"><?= $langCode === 'ar' ? 'مركز الدعم' : 'Support Center' ?></a>
        </div>
        <div class="copyright">
            Fatoora&copy; <?= date('Y') ?>. <?= $langCode === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' ?>
        </div>
    </div>
</footer>

<script src="home.js"></script>
</body>
</html>

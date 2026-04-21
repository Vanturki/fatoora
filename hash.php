<?php
// توليد كلمة مرور مشفّرة لاستخدامها في قاعدة البيانات
$password = 'admin1234';
$hashed = password_hash($password, PASSWORD_DEFAULT);
echo "<h2>Hashed Password:</h2>";
echo "<code>$hashed</code>";
?>

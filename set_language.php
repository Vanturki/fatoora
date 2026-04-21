<?php
session_start();


if (isset($_POST['lang'])) {
    $lang = $_POST['lang'];
    if (in_array($lang, ['en', 'ar'])) {
        $_SESSION['lang'] = $lang;
    }
}


$prev = $_SERVER['HTTP_REFERER'] ?? 'home.php';
header("Location: " . $prev);
exit();
?>

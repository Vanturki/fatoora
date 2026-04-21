<?php
include 'db_connect.php'; // الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // التحقق من وجود القيم المطلوبة
    if (!empty($_POST['name']) && !empty($_POST['message']) && isset($_POST['rating'])) {
        $name = trim($_POST['name']);
        $message = trim($_POST['message']);
        $rating = intval($_POST['rating']);

        // استخدام prepared statement لتفادي الحقن
        $stmt = $conn->prepare("INSERT INTO testimonials (name, message, rating) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $message, $rating);

        if ($stmt->execute()) {
            header("Location: home.php");
            exit();
        } else {
            echo "خطأ في الإدخال: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "يرجى تعبئة جميع الحقول المطلوبة.";
    }
}

$conn->close();
?>

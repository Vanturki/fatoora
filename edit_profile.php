<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $business_name = trim($_POST["business_name"]);
    $commercial_number = trim($_POST["commercial_number"]);

    $updateQuery = "UPDATE users SET username = ?, email = ?, phone = ?, business_name = ?, commercial_number = ? WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("sssssi", $username, $email, $phone, $business_name, $commercial_number, $user_id);

    if ($stmt->execute()) {
        header("Location: profile.php?updated=1");
        exit();
    } else {
        $error = "Something went wrong. Please try again.";
    }
}

// جلب البيانات الحالية
$query = "SELECT username, email, phone, business_name, commercial_number FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-profile-container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .edit-profile-container h2 {
            color: #1e52b4;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1e52b4;
        }

        .form-actions {
            text-align: center;
            margin-top: 25px;
        }

        .form-actions button {
            background-color: #1e52b4;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .form-actions button:hover {
            background-color: #163f8c;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #1e52b4;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="home.php">Home</a>
    <a href="menu.php">Menu</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</div>

<div class="edit-profile-container">
    <h2>Edit Profile</h2>

    <?php if (isset($error)): ?>
        <p style="color: red; text-align: center;"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
        </div>

        <div class="form-group">
            <label>Business Name:</label>
            <input type="text" name="business_name" value="<?= htmlspecialchars($user['business_name']) ?>">
        </div>

        <div class="form-group">
            <label>CR Number:</label>
            <input type="text" name="commercial_number" value="<?= htmlspecialchars($user['commercial_number']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit">Save Changes</button>
        </div>
    </form>

    <a class="back-link" href="profile.php">← Back to Profile</a>
</div>

</body>
</html>

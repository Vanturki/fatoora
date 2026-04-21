<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user_count = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$order_count = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Fatoora</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            max-width: 800px;
            margin: 40px auto;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="home.php">Home</a>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_orders.php">Orders</a>
    <a href="manage_users.php">Users</a>
    <a href="manage_menu.php">Menu</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main-container">
    <h1>Welcome Admin</h1>
    <div class="stats">
        <p><strong>Total Users:</strong> <?= $user_count ?></p>
        <p><strong>Total Orders:</strong> <?= $order_count ?></p>
    </div>

    <div class="chart-container">
        <canvas id="adminChart"></canvas>
    </div>

    <div class="chart-container">
        <canvas id="ordersChart"></canvas>
    </div>

    <div class="chart-container">
        <canvas id="usersChart"></canvas>
    </div>
</div>

<script>
// Doughnut chart: Users vs Orders
const adminChart = new Chart(document.getElementById('adminChart'), {
    type: 'doughnut',
    data: {
        labels: ['Users', 'Orders'],
        datasets: [{
            label: 'Dashboard Stats',
            data: [<?= $user_count ?>, <?= $order_count ?>],
            backgroundColor: ['rgba(54, 162, 235, 0.7)', 'rgba(255, 99, 132, 0.7)'],
            borderColor: ['rgba(54, 162, 235, 1)', 'rgba(255, 99, 132, 1)'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            title: {
                display: true,
                text: 'Fatoora Dashboard Overview'
            }
        }
    }
});

// Line chart: Daily Orders (Dummy data)
const ordersChart = new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: {
        labels: ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
        datasets: [{
            label: 'Daily Orders',
            data: [23, 45, 56, 38, 60, 72, 48],
            fill: false,
            borderColor: 'rgba(75, 192, 192, 1)',
            tension: 0.1
        }]
    }
});

// Bar chart: Monthly User Registrations (Dummy data)
const usersChart = new Chart(document.getElementById('usersChart'), {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May'],
        datasets: [{
            label: 'New Users',
            data: [5, 12, 20, 15, 8],
            backgroundColor: 'rgba(153, 102, 255, 0.6)',
            borderColor: 'rgba(153, 102, 255, 1)',
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>

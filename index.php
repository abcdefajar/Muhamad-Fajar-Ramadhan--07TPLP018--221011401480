<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard User | Travello</title>

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    background:
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url('assets/img/dashboard-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    flex-direction: column;
}

header {
    background: rgba(0,123,255,0.95);
    color: white;
    padding: 18px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.4);
}

header img {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: white;
    padding: 3px;
}

.container {
    width: 90%;
    max-width: 900px;
    margin: 70px auto;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(12px);
    border-radius: 18px;
    padding: 45px 40px;
    text-align: center;
    color: #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
}

.container h2 {
    font-size: 30px;
    margin-bottom: 8px;
}

.container p.subtitle {
    font-size: 16px;
    opacity: 0.95;
    margin-bottom: 30px;
}

.menu {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 35px;
}

.menu a {
    padding: 14px 28px;
    background: rgba(0,123,255,0.95);
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.25s;
    font-size: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.3);
}

.menu a:hover {
    transform: translateY(-3px);
    background: #0056b3;
}

.menu .logout {
    background: rgba(255,60,60,0.9);
}

.menu .logout:hover {
    background: rgb(200,0,0);
}

.tentang {
    margin-top: 35px;
    background: rgba(0,0,0,0.35);
    padding: 30px;
    border-radius: 15px;
}

.tentang h3 {
    margin-bottom: 15px;
    font-size: 22px;
}

.tentang p {
    max-width: 720px;
    margin: auto;
    line-height: 1.7;
    font-size: 15px;
    opacity: 0.95;
}

footer {
    background: rgba(0,123,255,0.95);
    color: #fff;
    text-align: center;
    padding: 12px;
    margin-top: auto;
    font-size: 13px;
}
</style>
</head>

<body>

<header>
    <img src="assets/img/logo.png">
    <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h2>
</header>

<div class="container">
    <h2>✈️ Travello Booking System</h2>
    <p class="subtitle">
        Pesan perjalanan antar kota dengan mudah, cepat, dan aman
    </p>

    <div class="menu">
        <a href="jadwal.php">📅 Lihat Jadwal Travel</a>
        <a href="riwayat.php">📜 Riwayat Pemesanan</a>
        <a href="tentang.php">ℹ️ Tentang Travello</a>
        <a href="logout.php" class="logout">🚪 Logout</a>
    </div>
</div>

<footer>
    &copy; <?= date('Y') ?> Travello Booking System
</footer>

</body>
</html>

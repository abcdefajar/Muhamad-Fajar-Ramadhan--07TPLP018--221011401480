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
<title>Jadwal Travel | Travello</title>

<style>

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    background: url('assets/img/dashboard-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    flex-direction: column;
}

header {
    background: rgba(0,123,255,0.95);
    color: white;
    padding: 18px;
    text-align: center;
}

.container {
    width: 90%;
    max-width: 950px;
    margin: 50px auto;
    background: rgba(255, 255, 255, 0);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 30px;
}

h3 {
    text-align: center;
    color: #fff;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255,255,255,0.75);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: rgba(0,123,255,0.95);
    padding: 12px;
    color: white;
}

td {
    padding: 12px;
    text-align: center;
}

a.btn {
    padding: 6px 14px;
    background: #007bff;
    color: white;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
}

.nav {
    text-align: center;
    margin-bottom: 15px;
}

.nav a {
    margin: 0 8px;
    color: #ffffff;
    text-decoration: none;
    font-weight: bold;
}
</style>
</head>

<body>

<header>
    <h2>📅 Jadwal Travel Travello</h2>
</header>

<div class="container">

    <div class="nav">
        <a href="index.php">🏠 Dashboard</a> |
        <a href="riwayat.php">📜 Riwayat</a>
    </div>

    <table>
        <tr>
            <th>Rute</th>
            <th>Kendaraan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = $conn->query("
            SELECT j.id_jadwal, r.asal, r.tujuan, r.harga,
                   k.nama AS kendaraan, j.tanggal, j.jam
            FROM jadwal j
            JOIN rute r ON j.id_rute = r.id_rute
            JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
            ORDER BY j.tanggal ASC
        ");

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['asal']} → {$row['tujuan']}</td>
                    <td>{$row['kendaraan']}</td>
                    <td>{$row['tanggal']}</td>
                    <td>{$row['jam']}</td>
                    <td>Rp ".number_format($row['harga'],0,',','.')."</td>
                    <td><a class='btn' href='booking.php?id={$row['id_jadwal']}'>Pesan</a></td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>Tidak ada jadwal tersedia</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

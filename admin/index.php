<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$sql = "
    SELECT j.id_jadwal, r.asal, r.tujuan, k.nama AS kendaraan, 
           j.tanggal, j.jam, r.harga
    FROM jadwal j
    JOIN rute r ON j.id_rute = r.id_rute
    JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
    ORDER BY j.tanggal ASC, j.jam ASC
";
$jadwals = $conn->query($sql);

$total_jadwal  = $conn->query("SELECT COUNT(*) AS jml FROM jadwal")->fetch_assoc()['jml'];
$total_booking = $conn->query("SELECT COUNT(*) AS jml FROM booking")->fetch_assoc()['jml'];
$total_rute    = $conn->query("SELECT COUNT(*) AS jml FROM rute")->fetch_assoc()['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<style>

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    color: #333;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.navbar {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
.nav-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.nav-left img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: white;
    padding: 3px;
    object-fit: cover;
}
.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-weight: bold;
}
.navbar a:hover {
    text-decoration: underline;
}

.container {
    width: 90%;
    max-width: 1100px;
    margin: 30px auto;
    flex: 1;
}

h2 {
    text-align: center;
    color: #007bff;
    margin-bottom: 25px;
}

/* ======== STATS CARD ======== */
.stats {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 25px;
}
.card {
    flex: 1;
    min-width: 220px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
    transition: transform 0.2s ease;
}
.card:hover {
    transform: translateY(-4px);
}
.card h3 {
    margin: 0;
    font-size: 22px;
    color: #007bff;
}
.card p {
    font-size: 16px;
    color: #555;
}

.btn {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    color: white;
    font-size: 14px;
}
.btn-add { background: #007bff; float: right; margin-bottom: 15px; }
.btn-edit { background: #28a745; }
.btn-del  { background: #dc3545; }
.btn:hover { opacity: 0.9; }

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}
th {
    background-color: #007bff;
    color: white;
}
tr:hover {
    background-color: #f1f1f1;
}

footer {
    text-align: center;
    padding: 15px 0;
    background: #fff;
    color: #666;
    font-size: 14px;
    border-top: 1px solid #ddd;
    box-shadow: 0 -1px 4px rgba(0,0,0,0.05);
}
footer strong { color: #000; }
footer span { color: #007bff; font-weight: 600; }
</style>

</head>
<body>

<div class="navbar">
    <div class="nav-left">
        <img src="../assets/img/logo.png" alt="Logo">
        <strong>Travello</strong>
    </div>
    <div class="nav-right">
        Selamat datang, <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong> (<?= ucfirst($_SESSION['role']) ?>) |
        <a href="index.php">Dashboard</a>
        <a href="bookings.php">Pemesanan</a>
        <a href="payments.php">Pembayaran</a>
        <a href="cetak_laporan.php">Cetak Laporan</a>
        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Dashboard Admin Travello</h2>

    <div class="stats">
        <div class="card">
            <h3><?= $total_jadwal ?></h3>
            <p>Total Jadwal</p>
        </div>

        <div class="card">
            <h3><?= $total_booking ?></h3>
            <p>Total Pemesanan</p>
        </div>

        <div class="card">
            <h3><?= $total_rute ?></h3>
            <p>Total Rute</p>
        </div>
    </div>

    <a class="btn btn-add" href="add_schedule.php">+ Tambah Jadwal</a>

    <table>
        <tr>
            <th>Rute</th>
            <th>Kendaraan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = $jadwals->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['asal']) ?> → <?= htmlspecialchars($row['tujuan']) ?></td>
            <td><?= htmlspecialchars($row['kendaraan']) ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($row['jam']) ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td>
                <a class="btn btn-edit" href="edit_schedule.php?id=<?= $row['id_jadwal'] ?>">Edit</a>
                <a class="btn btn-del" href="delete_schedule.php?id=<?= $row['id_jadwal'] ?>"
                   onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<footer>
    &copy; <?= date('Y') ?> <strong>Travello Booking System</strong> <span>@abcdefajar</span>
</footer>

</body>
</html>

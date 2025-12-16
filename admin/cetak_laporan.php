<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$result = $conn->query("
    SELECT 
        b.id_booking,
        p.nama AS nama_penumpang,
        CONCAT(r.asal, ' → ', r.tujuan) AS rute,
        b.tanggal_booking,
        b.total_harga,
        b.jumlah_tiket
    FROM booking b
    JOIN penumpang p ON b.id_penumpang = p.id_penumpang
    JOIN jadwal j ON b.id_jadwal = j.id_jadwal
    JOIN rute r ON j.id_rute = r.id_rute
    WHERE TRIM(LOWER(b.payment_status)) = 'paid'
    ORDER BY b.tanggal_booking DESC
");

$totalPendapatan = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Penjualan Tiket</title>
<style>

    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7fa; color: #333; line-height: 1.5; }

    .navbar {
        width: 100%;
        background: #1e3a5f;
        padding: 12px 25px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        margin-bottom: 30px;
    }
    .navbar img { height: 45px; cursor: pointer; }

    .container { width: 95%; max-width: 1200px; margin: auto; }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #1e3a5f;
        font-weight: 700;
        font-size: 28px;
    }

    button {
        background: #007bff;
        color: white;
        padding: 10px 25px;
        border: none;
        cursor: pointer;
        margin-bottom: 20px;
        border-radius: 5px;
        font-size: 15px;
        transition: all 0.3s ease;
    }
    button:hover { background: #0056b3; }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
        padding: 12px 15px;
        text-align: center;
        font-size: 14px;
    }
    th {
        background: #1e3a5f;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    tr:nth-child(even) { background: #f9f9f9; }
    tr:hover { background: #e6f0ff; }

    .total-box {
        margin-top: 25px;
        padding: 15px 25px;
        background: #2E8B57;
        color: #fff;
        font-size: 18px;
        font-weight: bold;
        width: fit-content;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    }

    @media (max-width: 768px) {
        th, td { font-size: 13px; padding: 10px; }
        h2 { font-size: 22px; }
        button { padding: 8px 20px; font-size: 14px; }
    }

    @media print {
        button, .navbar { display: none; }
        body { background: #fff; }
        table { box-shadow: none; }
    }
</style>
</head>
<body>

<div class="navbar">
    <a href="index.php"><img src="../assets/img/logo.png" alt="Logo"></a>
</div>

<div class="container">
<h2>Laporan Penjualan Tiket</h2>

<button onclick="window.print()">Print / Save PDF</button>

<table>
    <tr>
        <th>ID Booking</th>
        <th>Nama Penumpang</th>
        <th>Rute</th>
        <th>Jumlah Tiket</th>
        <th>Tanggal Booking</th>
        <th>Total Harga</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()):
            $totalPendapatan += $row['total_harga']; ?>
            <tr>
                <td><?= htmlspecialchars($row['id_booking']) ?></td>
                <td><?= htmlspecialchars($row['nama_penumpang']) ?></td>
                <td><?= htmlspecialchars($row['rute']) ?></td>
                <td><?= htmlspecialchars($row['jumlah_tiket']) ?></td>
                <td><?= htmlspecialchars($row['tanggal_booking']) ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="6">Belum ada data pembayaran lunas.</td></tr>
    <?php endif; ?>
</table>

<div class="total-box">
    Total Pendapatan: Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
</div>

</div>

</body>
</html>

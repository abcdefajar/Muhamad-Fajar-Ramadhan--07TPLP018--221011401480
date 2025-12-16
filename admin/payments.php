<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT 
            b.id_booking,
            p.nama AS nama_penumpang,
            r.asal,
            r.tujuan,
            j.tanggal,
            j.jam,
            b.jumlah_tiket,
            b.total_harga,
            b.payment_status
        FROM booking b
        JOIN penumpang p ON b.id_penumpang = p.id_penumpang
        JOIN jadwal j ON b.id_jadwal = j.id_jadwal
        JOIN rute r ON j.id_rute = r.id_rute
        ORDER BY b.id_booking DESC";

$bookings = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pembayaran</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #eef1f5;
        }

        .navbar {
            width: 100%;
            background: #1e3a5f;
            padding: 12px 25px;
            display: flex;
            align-items: center;
        }

        .navbar img {
            height: 40px;
        }

        .container {
            width: 95%;
            margin: auto;
            padding-top: 25px;
        }

        h2 {
            color: #1e3a5f;
            text-align: center;
            margin-bottom: 20px;
            font-size: 26px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        table th {
            background: #1e3a5f;
            color: #fff;
            padding: 12px;
            text-align: center;
            font-size: 15px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #dcdcdc;
            text-align: center;
            font-size: 14px;
        }

        tr:hover {
            background: #f1f7ff;
        }

        .btn-bayar {
            background: #2E8B57;
            padding: 7px 14px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-bayar:hover {
            background: #246c46;
        }

        .lunas {
            color: #1f8a1f;
            font-weight: bold;
        }

        .belum {
            color: red;
            font-weight: bold;
        }

        .alert-success {
            text-align: center;
            color: green;
            padding: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php">
        <img src="../assets/img/logo.png" alt="Logo">
    </a>
</div>

<div class="container">
    <h2>Manajemen Pembayaran</h2>

    <?php if (isset($_GET['done'])): ?>
        <p class="alert-success">Status berhasil diperbarui!</p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID Booking</th>
            <th>Nama Penumpang</th>
            <th>Rute</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Jumlah Tiket</th>
            <th>Total Harga</th>
            <th>Status Pembayaran</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = $bookings->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id_booking'] ?></td>
            <td><?= $row['nama_penumpang'] ?></td>
            <td><?= $row['asal'] ?> → <?= $row['tujuan'] ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['jam'] ?></td>
            <td><?= $row['jumlah_tiket'] ?></td>
            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>

            <td>
                <?php if ($row['payment_status'] == 'paid'): ?>
                    <span class="lunas">Lunas</span>
                <?php else: ?>
                    <span class="belum">Belum Bayar</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if ($row['payment_status'] != 'paid'): ?>
                    <a class="btn-bayar" href="update_payment.php?id=<?= $row['id_booking'] ?>">
                        Tandai Sudah Bayar
                    </a>
                <?php else: ?>
                    <span class="lunas">Lunas</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

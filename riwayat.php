<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan</title>

    <style>
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #eef1f5;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: #fff;
            font-size: 15px;
        }

        tr:hover {
            background: #f7f7f7;
        }

        .btn {
            display: inline-block;
            background: #17a2b8;
            color: white;
            padding: 7px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn:hover {
            background: #117a8b;
        }

        .btn-back {
            display: inline-block;
            background: #007bff;
            color: #fff;
            padding: 7px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .btn-back:hover {
            background: #0056b3;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>Riwayat Pemesanan Anda</h2>

    <a href="index.php" class="btn-back">← Kembali ke Beranda</a>

    <table>
        <tr>
            <th>ID Booking</th>
            <th>Rute</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Jumlah Tiket</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = "
            SELECT b.id_booking, b.jumlah_tiket, b.total_harga, j.tanggal, j.jam,
                   r.asal, r.tujuan, b.payment_status
            FROM booking b
            JOIN jadwal j ON b.id_jadwal = j.id_jadwal
            JOIN rute r ON j.id_rute = r.id_rute
            WHERE b.id_user = $user_id
            ORDER BY b.id_booking DESC
        ";

        $result = $conn->query($query);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                $statusColor = ($row['payment_status'] == 'paid') ? 'green' : 'red';
        ?>

        <tr>
            <td><?= $row['id_booking'] ?></td>
            <td><?= $row['asal'] ?> → <?= $row['tujuan'] ?></td>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['jam'] ?></td>
            <td><?= $row['jumlah_tiket'] ?></td>
            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
            <td style="color: <?= $statusColor ?>; font-weight: bold;">
                <?= ($row['payment_status'] == 'paid') ? 'Lunas' : 'Belum Bayar' ?>
            </td>
            <td>
                <a class="btn" href="print_tiket.php?id=<?= $row['id_booking'] ?>">Cetak Tiket</a>
            </td>
        </tr>

        <?php
            endwhile;
        else:
        ?>

        <tr>
            <td colspan="8">Belum ada riwayat pemesanan.</td>
        </tr>

        <?php endif; ?>
    </table>

</div>

</body>
</html>

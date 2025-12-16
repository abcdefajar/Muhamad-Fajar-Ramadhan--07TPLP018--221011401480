<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$sql = "SELECT b.id_booking, u.nama, r.asal, r.tujuan, j.tanggal, j.jam, b.jumlah_tiket, b.total_harga
        FROM booking b
        JOIN users u ON b.id_user = u.id_user
        JOIN jadwal j ON b.id_jadwal = j.id_jadwal
        JOIN rute r ON j.id_rute = r.id_rute
        ORDER BY b.id_booking DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pemesanan</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2f7;
        margin: 0;
        padding: 0;
    }

    .nav {
        background: #007bff;
        padding: 12px 20px;
        display: flex;
        align-items: center;
    }

    .nav img {
        height: 40px;
    }

    h2 {
        text-align: center;
        color: #333;
        margin: 30px 0 10px;
    }

    .table-container {
        width: 95%;
        max-width: 1200px;
        margin: 10px auto 40px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(0,0,0,0.1);
    }

    thead th {
        background: #007bff;
        color: #fff;
        padding: 12px;
        text-align: center;
        font-size: 15px;
    }

    tbody td {
        padding: 10px;
        border-bottom: 1px solid #e6e6e6;
        text-align: center;
        font-size: 14px;
        color: #333;
    }

    tr:hover td {
        background: #f8fafc;
    }

    .btn-delete {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        transition: 0.2s;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    @media (max-width: 600px) {
        thead th, tbody td {
            font-size: 12px;
            padding: 8px;
        }
        .btn-delete {
            padding: 4px 8px;
            font-size: 12px;
        }
    }
</style>

<script>
function confirmDelete(id) {
    if (confirm("Apakah Anda yakin ingin menghapus pemesanan ini?")) {
        window.location = "delete_booking.php?id=" + id;
    }
}
</script>
</head>

<body>

    <div class="nav">
        <a href="index.php">
            <img src="../assets/img/logo.png" alt="Travello">
        </a>
    </div>

    <h2>Daftar Pemesanan Tiket</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Rute</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id_booking'] ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['asal']) ?> → <?= htmlspecialchars($row['tujuan']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= htmlspecialchars($row['jam']) ?></td>
                            <td><?= htmlspecialchars($row['jumlah_tiket']) ?></td>
                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <button class="btn-delete" onclick="confirmDelete(<?= $row['id_booking'] ?>)">Hapus</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">Belum ada data pemesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>

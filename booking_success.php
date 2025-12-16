<?php
require 'config.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT b.*, 
               u.nama AS nama_user, 
               r.asal, r.tujuan, r.harga, 
               j.tanggal, j.jam, 
               k.nama AS kendaraan
        FROM booking b
        JOIN users u ON b.id_user = u.id_user
        JOIN jadwal j ON b.id_jadwal = j.id_jadwal
        JOIN rute r ON j.id_rute = r.id_rute
        JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
        WHERE b.id_booking = $id";

$data = $conn->query($sql)->fetch_assoc();

if (!$data) die("❌ Data booking tidak ditemukan.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pemesanan Berhasil</title>

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: linear-gradient(135deg, #d1f5e0, #c7e7ff);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .cloud {
      position: absolute;
      width: 250px;
      height: 80px;
      background: rgba(255,255,255,0.7);
      border-radius: 50px;
      filter: blur(8px);
      animation: moveClouds 25s linear infinite;
    }

    .cloud:nth-child(1) { top: 10%; left: -200px; animation-delay: 0s; }
    .cloud:nth-child(2) { top: 30%; left: -300px; animation-delay: 4s; }
    .cloud:nth-child(3) { top: 55%; left: -250px; animation-delay: 8s; }

    @keyframes moveClouds {
      0% { transform: translateX(0); }
      100% { transform: translateX(150vw); }
    }

    .card {
      position: relative;
      background: #ffffffcc;
      backdrop-filter: blur(8px);
      width: 520px;
      padding: 40px 45px;
      border-radius: 18px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.18);
      animation: fadeIn 0.6s ease-out;
    }

    h2 {
      text-align: center;
      color: #2e7d32;
      margin-bottom: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      font-size: 24px;
    }

    h2 span {
      font-size: 26px;
      animation: pop 1s ease infinite alternate;
    }

    @keyframes pop {
      from { transform: scale(1); }
      to   { transform: scale(1.15); }
    }

    .info {
      font-size: 16px;
      margin: 10px 0;
      color: #333;
    }

    .info b {
      display: inline-block;
      width: 160px;
      color: #555;
    }

    .total {
      text-align: center;
      font-weight: bold;
      font-size: 20px;
      margin-top: 25px;
      color: #0d47a1;
    }

    .actions {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      margin-top: 30px;
    }

    .btn {
      background: #007bff;
      color: white;
      text-decoration: none;
      padding: 12px;
      border-radius: 10px;
      text-align: center;
      font-size: 15px;
      flex: 1;
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      transition: 0.25s;
    }

    .btn:hover {
      transform: translateY(-2px);
      background: #0056b3;
    }

    .btn-secondary {
      background: #43a047;
    }

    .btn-secondary:hover {
      background: #2e7d32;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="cloud"></div>
  <div class="cloud"></div>
  <div class="cloud"></div>

  <div class="card">
    <h2><span>✅</span> Pemesanan Berhasil!</h2>

    <div class="info"><b>Nama User</b>: <?= htmlspecialchars($data['nama_user']) ?></div>
    <div class="info"><b>Rute</b>: <?= htmlspecialchars($data['asal']) ?> → <?= htmlspecialchars($data['tujuan']) ?></div>
    <div class="info"><b>Kendaraan</b>: <?= htmlspecialchars($data['kendaraan']) ?></div>
    <div class="info"><b>Tanggal</b>: <?= htmlspecialchars($data['tanggal']) ?> (<?= htmlspecialchars($data['jam']) ?>)</div>
    <div class="info"><b>Jumlah Tiket</b>: <?= htmlspecialchars($data['jumlah_tiket']) ?></div>

    <div class="total">
      Total Bayar: Rp <?= number_format($data['total_harga'], 0, ',', '.') ?>
    </div>

    <div class="actions">
      <a class="btn" href="index.php">Kembali ke Beranda</a>
      <a class="btn btn-secondary" href="print_tiket.php?id=<?= $id ?>" target="_blank">🖨 Cetak Tiket</a>
    </div>
  </div>

</body>
</html>

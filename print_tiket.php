<?php
require 'config.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT b.*, 
               u.nama AS nama_user, 
               u.email AS email_user, 
               r.asal, r.tujuan, 
               k.nama AS kendaraan, 
               j.tanggal, j.jam
        FROM booking b
        JOIN users u ON b.id_user = u.id_user
        JOIN jadwal j ON b.id_jadwal = j.id_jadwal
        JOIN rute r ON j.id_rute = r.id_rute
        JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
        WHERE b.id_booking = '$id'";

$result = $conn->query($sql);
if (!$result || $result->num_rows == 0) {
    die("<h3 style='text-align:center; margin-top:50px;'>❌ Data tiket tidak ditemukan atau sudah dihapus.</h3>");
}
$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Tiket - Travel Booking</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      color: #333;
      margin: 0;
      padding: 20px;
    }
    .ticket {
      width: 700px;
      margin: auto;
      border: 2px dashed #1976d2;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .header {
      text-align: center;
      border-bottom: 2px solid #1976d2;
      padding-bottom: 10px;
      margin-bottom: 20px;
    }
    .header img {
      width: 80px;
      vertical-align: middle;
    }
    .header h2 {
      display: inline-block;
      color: #1976d2;
      margin-left: 10px;
    }
    .details {
      margin-top: 20px;
      font-size: 16px;
      line-height: 1.8;
    }
    .details b {
      width: 160px;
      display: inline-block;
      color: #555;
    }
    .total {
      text-align: right;
      font-weight: bold;
      font-size: 18px;
      color: #1565c0;
      margin-top: 20px;
      border-top: 2px solid #1976d2;
      padding-top: 10px;
    }
    .footer {
      text-align: center;
      margin-top: 40px;
      font-size: 13px;
      color: #777;
    }
    .print-btn {
      display: block;
      margin: 30px auto 0;
      width: 200px;
      text-align: center;
      background: #1976d2;
      color: white;
      padding: 10px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
    .print-btn:hover {
      background: #0d47a1;
    }
    @media print {
      .print-btn { display: none; }
      body { background: white; }
    }
  </style>
</head>
<body>

<div class="ticket">
  <div class="header">
    <img src="assets/img/logo.png" alt="Logo">
    <h2>Travello Booking Ticket</h2>
  </div>

  <div class="details">
    <p><b>Nama Pemesan</b>: <?= htmlspecialchars($data['nama_user']) ?></p>
    <p><b>Email</b>: <?= htmlspecialchars($data['email_user']) ?></p>
    <p><b>Rute</b>: <?= htmlspecialchars($data['asal']) ?> → <?= htmlspecialchars($data['tujuan']) ?></p>
    <p><b>Kendaraan</b>: <?= htmlspecialchars($data['kendaraan']) ?></p>
    <p><b>Tanggal Berangkat</b>: <?= htmlspecialchars($data['tanggal']) ?> (<?= htmlspecialchars($data['jam']) ?>)</p>
    <p><b>Jumlah Tiket</b>: <?= htmlspecialchars($data['jumlah_tiket']) ?></p>
  </div>

  <div class="total">
    Total Bayar: Rp <?= number_format($data['total_harga'], 0, ',', '.') ?>
  </div>

  <a href="#" onclick="window.print()" class="print-btn">🖨 Cetak Tiket</a>

  <div class="footer">
    <p>Terima kasih telah memesan di <b>Travel Booking System</b>.<br>
    Harap tunjukkan tiket ini saat keberangkatan.</p>
  </div>
</div>

</body>
</html>

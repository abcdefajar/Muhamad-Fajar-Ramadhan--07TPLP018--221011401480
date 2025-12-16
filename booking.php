<?php
session_start();
require 'config.php';
require 'includes/functions.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$sql = "
    SELECT j.id_jadwal, r.asal, r.tujuan, r.harga, 
           k.nama AS kendaraan, j.tanggal, j.jam
    FROM jadwal j
    JOIN rute r ON j.id_rute = r.id_rute
    JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
    WHERE j.id_jadwal = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) { 
    die("
        <div style='text-align:center; margin-top:50px; font-size:18px;'>
            ❌ Jadwal tidak ditemukan.
        </div>
    ");
}
?>

<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0; 
}

.booking-container {
    max-width: 500px;
    margin: 40px auto; 
    background: #fff;
    border-radius: 10px;
    padding: 25px 30px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}


  .booking-container h3 {
    text-align: center;
    color: #007bff;
    margin-bottom: 15px;
  }

  .trip-info {
    background: #f0f7ff;
    border-left: 4px solid #007bff;
    padding: 12px 15px;
    margin-bottom: 20px;
    border-radius: 5px;
  }

  .trip-info p {
    margin: 5px 0;
    color: #333;
    font-size: 14px;
  }

  label {
    font-weight: 600;
    margin-bottom: 5px;
    display: block;
  }

  input[type="text"],
  input[type="email"],
  input[type="number"] {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    transition: 0.2s;
  }

  input:focus {
    border-color: #007bff;
  }

  button {
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
  }

  button:hover {
    background: #0056b3;
  }

  .back-link {
    text-align: center;
    margin-top: 15px;
  }

  .back-link a {
    color: #007bff;
    text-decoration: none;
  }

  .back-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="booking-container">
  <h3>Form Pemesanan Tiket</h3>

  <div class="trip-info">
    <p><b>Rute:</b> <?= htmlspecialchars($data['asal']) ?> → <?= htmlspecialchars($data['tujuan']) ?></p>
    <p><b>Kendaraan:</b> <?= htmlspecialchars($data['kendaraan']) ?></p>
    <p><b>Tanggal:</b> <?= htmlspecialchars($data['tanggal']) ?> (<?= htmlspecialchars($data['jam']) ?>)</p>
    <p><b>Harga per Tiket:</b> 
        <span style="color:#007bff;">
            Rp <?= number_format($data['harga'], 0, ',', '.') ?>
        </span>
    </p>
  </div>

  <form method="POST" action="booking_process.php">
    <input type="hidden" name="id_jadwal" value="<?= $data['id_jadwal'] ?>">

    <label>Nama Lengkap</label>
    <input 
      type="text" 
      name="nama" 
      value="<?= htmlspecialchars($_SESSION['nama']) ?>" 
      placeholder="Masukkan nama Anda" 
      required
    >

    <label>Email</label>
    <input 
      type="email" 
      name="email" 
      placeholder="Contoh: email@domain.com" 
      required
    >

    <label>No. HP</label>
    <input 
      type="text" 
      name="no_hp" 
      placeholder="08xxxxxxxxxx" 
      required
    >

    <label>Jumlah Tiket</label>
    <input 
      type="number" 
      name="jumlah" 
      min="1" 
      max="10" 
      required
    >

    <button type="submit">Pesan Sekarang</button>
  </form>

  <div class="back-link">
    <a href="index.php">← Kembali ke Daftar Jadwal</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

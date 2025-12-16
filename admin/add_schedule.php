<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_rute = $_POST['id_rute'];
    $id_kendaraan = $_POST['id_kendaraan'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];

    $stmt = $conn->prepare("INSERT INTO jadwal (id_rute, id_kendaraan, tanggal, jam) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $id_rute, $id_kendaraan, $tanggal, $jam);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "❌ Gagal menambah jadwal: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Jadwal Travel</title>
<style>
body {
  font-family: 'Segoe UI', Arial, sans-serif;
  background-color: #f4f6f9;
  margin: 0;
  padding: 0;
}
.navbar {
  background-color: #007bff;
  color: white;
  text-align: center;
  padding: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.navbar a {
  color: white;
  text-decoration: none;
  margin: 0 15px;
  font-weight: bold;
}
.navbar a:hover {
  text-decoration: underline;
}
.container {
  width: 420px;
  margin: 60px auto;
  background: white;
  padding: 30px 40px;
  border-radius: 12px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
h2 {
  text-align: center;
  color: #007bff;
  margin-bottom: 25px;
}
label {
  font-weight: 600;
  display: block;
  margin-bottom: 6px;
  color: #333;
}
select, input[type="date"], input[type="time"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 6px;
  margin-bottom: 15px;
  font-size: 15px;
  transition: border-color 0.2s ease;
}
select:focus, input:focus {
  border-color: #007bff;
  outline: none;
}
button {
  width: 100%;
  background-color: #007bff;
  color: white;
  border: none;
  padding: 12px;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  font-weight: 600;
  transition: background 0.3s ease;
}
button:hover {
  background-color: #0056b3;
}
.back {
  display: block;
  text-align: center;
  margin-top: 15px;
}
.back a {
  color: #007bff;
  text-decoration: none;
  font-weight: 500;
}
.back a:hover {
  text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">
  <h2>🚌 Tambah Jadwal Travel</h2>

  <form method="post">
    <label>Rute</label>
    <select name="id_rute" required>
      <?php
      $rute = $conn->query("SELECT * FROM rute");
      if ($rute && $rute->num_rows > 0) {
          while ($r = $rute->fetch_assoc()) {
              echo "<option value='{$r['id_rute']}'>{$r['asal']} → {$r['tujuan']}</option>";
          }
      } else {
          echo "<option disabled>Tidak ada data rute</option>";
      }
      ?>
    </select>

    <label>Kendaraan</label>
    <select name="id_kendaraan" required>
      <?php
      $kendaraan = $conn->query("SELECT * FROM kendaraan");
      if ($kendaraan && $kendaraan->num_rows > 0) {
          while ($k = $kendaraan->fetch_assoc()) {
              echo "<option value='{$k['id_kendaraan']}'>{$k['nama']}</option>";
          }
      } else {
          echo "<option disabled>Tidak ada kendaraan</option>";
      }
      ?>
    </select>

    <label>Tanggal</label>
    <input type="date" name="tanggal" required>

    <label>Jam</label>
    <input type="time" name="jam" required>

    <button type="submit">Tambah Jadwal</button>
  </form>

  <div class="back">
    <a href="index.php">← Kembali ke Dashboard</a>
  </div>
</div>

</body>
</html>

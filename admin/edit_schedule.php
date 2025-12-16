<?php
session_start();
include '../config.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = (int)$_GET['id'];

$sql = "
    SELECT jadwal.*, rute.harga, rute.asal, rute.tujuan
    FROM jadwal
    JOIN rute ON jadwal.id_rute = rute.id_rute
    WHERE jadwal.id_jadwal = $id
";
$data = $conn->query($sql)->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_rute       = (int)$_POST['id_rute'];
    $id_kendaraan  = (int)$_POST['id_kendaraan'];
    $tanggal       = $_POST['tanggal'];
    $jam           = $_POST['jam'];
    $harga         = (int)$_POST['harga'];

    // Update jadwal
    $conn->query("
        UPDATE jadwal SET
        id_rute = $id_rute,
        id_kendaraan = $id_kendaraan,
        tanggal = '$tanggal',
        jam = '$jam'
        WHERE id_jadwal = $id
    ");

    $conn->query("
        UPDATE rute SET harga = $harga
        WHERE id_rute = $id_rute
    ");

    header("Location: index.php?msg=updated");
    exit;
}

$rute      = $conn->query("SELECT * FROM rute");
$kendaraan = $conn->query("SELECT * FROM kendaraan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Jadwal Travel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background: #eef2f7; }
    .card-custom {
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    }
    .form-select, .form-control {
        height: 45px;
        border-radius: 10px;
    }
    .btn {
        border-radius: 10px;
    }
</style>
</head>

<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="card card-custom bg-white">
                <h4 class="text-center mb-4">✏️ Edit Jadwal Travel</h4>

                <form method="POST">

                    <label>Rute</label>
                    <select name="id_rute" class="form-select mb-3" required>
                        <?php while ($rt = $rute->fetch_assoc()) : ?>
                            <option value="<?= $rt['id_rute']; ?>"
                                <?= ($rt['id_rute'] == $data['id_rute']) ? 'selected' : '' ?>>
                                <?= $rt['asal'] . " → " . $rt['tujuan']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>Kendaraan</label>
                    <select name="id_kendaraan" class="form-select mb-3" required>
                        <?php while ($kv = $kendaraan->fetch_assoc()) : ?>
                            <option value="<?= $kv['id_kendaraan']; ?>"
                                <?= ($kv['id_kendaraan'] == $data['id_kendaraan']) ? 'selected' : '' ?>>
                                <?= $kv['nama']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label>Tanggal</label>
                    <input type="date" name="tanggal"
                           value="<?= $data['tanggal']; ?>"
                           class="form-control mb-3" required>

                    <label>Jam</label>
                    <input type="time" name="jam"
                           value="<?= $data['jam']; ?>"
                           class="form-control mb-3" required>

                    <label>Harga</label>
                    <input type="number" name="harga"
                           value="<?= $data['harga']; ?>"
                           class="form-control mb-4" required>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            Simpan Perubahan
                        </button>

                        <a href="index.php" class="btn btn-secondary">
                            ← Kembali
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

</body>
</html>

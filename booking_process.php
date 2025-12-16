<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_jadwal = $_POST['id_jadwal'] ?? null;
    $jumlah = $_POST['jumlah'] ?? null;
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';

    $id_user = $_SESSION['user_id'];

    if (!$id_jadwal || !$jumlah) {
        die("❌ Data tidak lengkap.");
    }

    $result = $conn->query("SELECT r.harga FROM jadwal j JOIN rute r ON j.id_rute=r.id_rute WHERE j.id_jadwal=$id_jadwal");
    if (!$result || $result->num_rows == 0) {
        die("❌ Jadwal tidak ditemukan.");
    }

    $harga = $result->fetch_assoc()['harga'];
    $total = $harga * $jumlah;

    $stmtPen = $conn->prepare("INSERT INTO penumpang (nama, email, no_hp) VALUES (?, ?, ?)");
    $stmtPen->bind_param("sss", $nama, $email, $no_hp);
    $stmtPen->execute();
    $id_penumpang = $stmtPen->insert_id;

    $stmt = $conn->prepare("INSERT INTO booking (id_jadwal, id_user, id_penumpang, jumlah_tiket, total_harga, tanggal_booking) 
                            VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiid", $id_jadwal, $id_user, $id_penumpang, $jumlah, $total);
    $stmt->execute();
    $id_booking = $stmt->insert_id;

    header("Location: booking_success.php?id=$id_booking");
    exit;
} else {
    die("Akses tidak valid.");
}
?>

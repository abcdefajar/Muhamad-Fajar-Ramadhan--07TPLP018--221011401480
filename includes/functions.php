<?php
require_once __DIR__ . '/../config.php';

function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function get_all_jadwal($conn) {
    $sql = "SELECT j.id_jadwal, r.asal, r.tujuan, r.harga, k.nama AS kendaraan, j.tanggal, j.jam
            FROM jadwal j
            JOIN rute r ON j.id_rute = r.id_rute
            JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
            ORDER BY j.tanggal, j.jam";
    return $conn->query($sql);
}

function get_jadwal_by_id($conn, $id) {
    $stmt = $conn->prepare("SELECT j.*, r.asal, r.tujuan, r.harga, k.nama AS kendaraan
                            FROM jadwal j
                            JOIN rute r ON j.id_rute = r.id_rute
                            JOIN kendaraan k ON j.id_kendaraan = k.id_kendaraan
                            WHERE j.id_jadwal = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function validate_input($data) {
    return trim(strip_tags($data));
}
?>

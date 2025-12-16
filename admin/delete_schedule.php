<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

$check = $conn->query("SELECT COUNT(*) AS jml FROM booking WHERE id_jadwal='$id'")->fetch_assoc();

if ($check['jml'] > 0) {
    echo "<script>
        alert('❌ Jadwal ini tidak dapat dihapus karena sudah ada pemesanan!');
        window.location.href='index.php';
    </script>";
    exit;
}

$conn->query("DELETE FROM jadwal WHERE id_jadwal='$id'");
header("Location: index.php");
exit;
?>

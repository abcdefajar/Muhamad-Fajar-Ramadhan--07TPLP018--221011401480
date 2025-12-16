<?php
ob_start();
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("ID Booking tidak ditemukan.");
}

$id = intval($_GET['id']);
$status = "paid"; 

$stmt = $conn->prepare("UPDATE booking SET payment_status=? WHERE id_booking=?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    ob_end_clean(); 
    header("Location: payments.php?done=1");
    exit;
} else {
    ob_end_clean();
    echo "Gagal update: " . $stmt->error;
}

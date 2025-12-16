<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

if ($id) {
    
    $conn->query("DELETE FROM booking WHERE id_booking = $id");

    header("Location: bookings.php?msg=deleted");
    exit;
} else {
    echo "ID tidak valid.";
}
?>

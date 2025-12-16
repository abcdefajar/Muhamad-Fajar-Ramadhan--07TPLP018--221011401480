<?php
require 'config.php';

$conn->query("INSERT INTO rute (asal, tujuan, harga) VALUES
('Jakarta', 'Bandung', 150000),
('Jakarta', 'Yogyakarta', 300000),
('Bandung', 'Semarang', 250000)");

$conn->query("INSERT INTO kendaraan (nama, kapasitas) VALUES
('Toyota Hiace', 12),
('Isuzu Elf', 16),
('Bus Pariwisata', 30)");

$conn->query("INSERT INTO jadwal (id_rute, id_kendaraan, tanggal, jam) VALUES
(1, 1, CURDATE(), '08:00:00'),
(1, 2, CURDATE(), '13:00:00'),
(2, 3, CURDATE(), '07:30:00'),
(3, 2, CURDATE(), '09:00:00')");

echo "✅ Data awal berhasil ditambahkan!";
?>

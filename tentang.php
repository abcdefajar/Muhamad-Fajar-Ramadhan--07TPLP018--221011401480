<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tentang Travello</title>

<style>
* { box-sizing: border-box; }

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    margin: 0;
    min-height: 100vh;
    background:
        linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url('assets/img/dashboard-bg.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #fff;
}

.container {
    max-width: 950px;
    margin: 70px auto;
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(12px);
    padding: 45px 45px;
    border-radius: 18px;
    box-shadow: 0 12px 35px rgba(0,0,0,0.45);
}
.container h2 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 30px;
}

.section {
    margin-bottom: 35px;
}

.section h3 {
    font-size: 23px;
    margin-bottom: 12px;
    color: #ffe066;
}

.section p {
    line-height: 1.9;
    font-size: 15.5px;
    text-align: justify;
    opacity: 0.95;
}

.section ul {
    margin-top: 10px;
    padding-left: 22px;
}

.section ul li {
    margin-bottom: 9px;
    line-height: 1.7;
}
.contact {
    background: rgba(0,0,0,0.35);
    padding: 25px;
    border-radius: 14px;
}

.contact p {
    margin: 8px 0;
    font-size: 15px;
}

.back {
    display: block;
    width: fit-content;
    margin: 45px auto 0;
    padding: 12px 30px;
    background: rgba(0,123,255,0.95);
    color: #fff;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.25s;
}

.back:hover {
    background: #0056b3;
    transform: translateY(-2px);
}
</style>
</head>

<body>

<div class="container">

    <h2>🚐 Tentang Travello</h2>

    <div class="section">
        <h3>📌 Profil Travello</h3>
        <p>
            <strong>Travello</strong> adalah perusahaan jasa travel antar kota yang
            berfokus pada kenyamanan, keamanan, dan ketepatan waktu perjalanan.
            Kami melayani berbagai rute populer dengan armada kendaraan yang
            terawat dan pengemudi berpengalaman.
        </p>
        <p>
            Travello hadir sebagai solusi perjalanan darat yang praktis bagi
            masyarakat yang membutuhkan transportasi antar kota dengan harga
            terjangkau dan pelayanan profesional.
        </p>
    </div>

    <div class="section">
        <h3>🚌 Layanan Kami</h3>
        <ul>
            <li>Travel antar kota dengan jadwal keberangkatan setiap hari.</li>
            <li>Armada nyaman seperti Hiace dan Elf dengan AC dan kursi ergonomis.</li>
            <li>Penjemputan dan pengantaran di titik tertentu.</li>
            <li>Pemesanan tiket secara online dan mudah.</li>
        </ul>
    </div>

    <div class="section">
        <h3>⭐ Keunggulan Travello</h3>
        <ul>
            <li>Harga transparan dan kompetitif.</li>
            <li>Driver profesional dan berpengalaman.</li>
            <li>Armada terawat dan rutin dicek.</li>
            <li>Pelayanan ramah dan responsif.</li>
            <li>Jadwal fleksibel dan tepat waktu.</li>
        </ul>
    </div>

    <div class="section">
        <h3>🎁 Promo & Penawaran</h3>
        <p>
            Travello secara berkala menghadirkan promo menarik seperti potongan
            harga untuk pelanggan setia, promo perjalanan pulang-pergi, serta
            diskon khusus pada momen tertentu. Pantau jadwal dan promo terbaru
            melalui aplikasi Travello.
        </p>
    </div>

    <div class="section contact">
        <h3>📞 Informasi Kontak</h3>
        <p><strong>Alamat:</strong> Jl. Raya Pamulang No. 88, Tangerang Selatan</p>
        <p><strong>Telepon / WhatsApp:</strong> 0896-1234-5678</p>
        <p><strong>Email:</strong> info@travello.co.id</p>
        <p><strong>Jam Operasional:</strong> Setiap hari, 06.00 – 22.00 WIB</p>
    </div>

    <a href="index.php" class="back">⬅ Kembali ke Dashboard</a>

</div>

</body>
</html>

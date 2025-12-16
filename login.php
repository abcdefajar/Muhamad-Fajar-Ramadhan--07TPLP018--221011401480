<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/index.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "⚠️ Password salah!";
        }
    } else {
        $error = "⚠️ Email tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Travello</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            height: 100vh;
            background: url('assets/img/background.jpg') no-repeat center center fixed;
            background-size: cover;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-wrapper {
            width: 1100px;
            max-width: 95%;
            min-height: 600px;
            display: flex;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0,0,0,0.35);
            animation: fadeIn 0.6s ease;
        }

        .auth-info {
            flex: 1.2;
            background: linear-gradient(135deg, #0d6efd, #003f88);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-info h1 {
            font-size: 38px;
            margin-bottom: 15px;
        }

        .auth-info h3 {
            font-size: 18px;
            margin-top: 25px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }

        .auth-info p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .auth-info ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .auth-info ul li {
            margin-bottom: 10px;
            font-size: 15px;
        }

        .auth-form {
            flex: 1;
            padding: 50px;
        }

        .auth-form h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
            font-size: 28px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #003f88;
        }

        .register-link {
            text-align: center;
            margin-top: 18px;
            font-size: 15px;
        }

        .register-link a {
            color: #0d6efd;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .auth-wrapper {
                flex-direction: column;
            }
            .auth-info {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-info">
        <h1>Travello Indonesia</h1>
        <p>
            Travello Indonesia adalah layanan pemesanan travel
            terpercaya yang melayani berbagai rute antar kota
            dengan armada nyaman, aman, dan harga terjangkau.
        </p>

        <h3>Informasi Perusahaan</h3>
        <ul>
            <li>📍 <strong>Alamat:</strong> Jl. Raya Pamulang No. 88, Tangerang Selatan</li>
            <li>📞 <strong>Telepon:</strong> 0896-1234-5678</li>
            <li>📧 <strong>Email:</strong> support@travello.id</li>
        </ul>

        <h3>Layanan Kami</h3>
        <ul>
            <li>🚍 Travel Antar Kota & Provinsi</li>
            <li>🚌 Armada Nyaman & Ber-AC</li>
            <li>👨‍✈️ Driver Berpengalaman</li>
            <li>💳 Pembayaran Aman & Mudah</li>
        </ul>
    </div>

    <div class="auth-form">
        <h2>Login Travello</h2>

        <?php if (isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

        <p class="register-link">
            Belum punya akun? <a href="register.php">Daftar</a>
        </p>
    </div>

</div>

</body>
</html>

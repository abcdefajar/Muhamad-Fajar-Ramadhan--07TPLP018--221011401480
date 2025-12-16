<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Travello Booking System</title>
  <link rel="stylesheet" href="assets/css/styles.css">
  <style>
   
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background-color: #f4f6f9;
      color: #333;
    }

    .navbar {
      background-color: #007bff;
      color: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
      padding: 10px 0;
    }

    .navbar .container {
      width: 90%;
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo {
      display: flex;
      align-items: center;
      font-size: 22px;
      font-weight: 600;
      color: #fff;
    }

    .logo img {
      width: 45px;
      height: auto;
      margin-right: 10px;
      vertical-align: middle;
    }

    .nav-links {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    .nav-links a {
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    .nav-links a:hover {
      color: #ffeb3b;
    }

    main {
      min-height: 80vh;
      padding: 30px 0;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #222;
    }

    footer {
      background-color: #1b1f24;
      color: #ccc;
      text-align: center;
      padding: 15px 10px;
      font-size: 14px;
      margin-top: 40px;
    }

    footer span {
      color: #ff5555;
    }
  </style>
</head>
<body>
<header>
  <nav class="navbar">
    <div class="container">
      <div class="logo">
        <img src="assets/img/logo.png" alt="Logo">
        TravelloBooking
      </div>
      <ul class="nav-links">
        <li><a href="index.php">Beranda</a></li>
      </ul>
    </div>
  </nav>
</header>
<main>

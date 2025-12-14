<?php
include 'koneksi.php';

// Hitung jumlah data
$jumlah_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));
$jumlah_kategori = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kategori"));
$jumlah_wisata = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM destinasi"));
$jumlah_favorit = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM favorit"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Wisata</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .sidebar {
            width: 200px;
            background: #333;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            padding-top: 20px;
        }
        .sidebar h3 {
            text-align:center;
            margin-bottom:20px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background: #555;
        }

        .main-content {
            margin-left: 200px;
            padding: 20px;
        }

        .card-box {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
            gap: 20px;
        }
        .box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .box h3 {
            margin:0;
            font-size:16px;
            color:#777;
        }
        .box p {
            font-size:32px;
            font-weight:bold;
            margin:8px 0 0;
            color:#333;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>Admin Wisata</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="user.php">👤 User</a>
    <a href="kategori.php">📂 Kategori</a>
    <a href="wisata.php">🗺️ Wisata</a>
    <a href="favorit1.php">⭐ Favorit</a>
</div>

<div class="main-content">
    <h2>Dashboard</h2>

    <div class="card-box">
        <div class="box">
            <h3>Jumlah User</h3>
            <p><?= $jumlah_user ?></p>
        </div>

        <div class="box">
            <h3>Jumlah Kategori</h3>
            <p><?= $jumlah_kategori ?></p>
        </div>

        <div class="box">
            <h3>Jumlah Wisata</h3>
            <p><?= $jumlah_wisata ?></p>
        </div>

        <div class="box">
            <h3>Favorit</h3>
            <p><?= $jumlah_favorit ?></p>
        </div>
    </div>
</div>

</body>
</html>

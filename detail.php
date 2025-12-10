<?php
include 'koneksi.php';
session_start();

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index1.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data destinasi
$q = mysqli_query($conn, "
    SELECT d.*, k.kategori 
    FROM destinasi d
    JOIN kategori k ON d.id_kategori = k.id_kategori
    WHERE d.id_destinasi = $id
");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($data['nama_destinasi']) ?></title>
    <style>
        body {
            margin:0;
            font-family: Arial, sans-serif;
            background:#f4f4f4;
        }
        .container {
            max-width:900px;
            margin:30px auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 3px 10px rgba(0,0,0,0.15);
        }
        img {
            width:100%;
            max-height:400px;
            object-fit:cover;
            border-radius:8px;
        }
        h1 {
            margin-top:15px;
        }
        .tag {
            display:inline-block;
            background:#333;
            color:#fff;
            padding:5px 10px;
            border-radius:20px;
            font-size:13px;
            margin-bottom:10px;
        }
        .desc {
            margin-top:15px;
            line-height:1.8;
            color:#444;
        }
        .back {
            display:inline-block;
            margin-top:20px;
            text-decoration:none;
            background:#333;
            color:#fff;
            padding:10px 15px;
            border-radius:6px;
        }
        .back:hover {
            background:#555;
        }
        .fav {
            background:#e91e63;
            margin-left:10px;
        }
    </style>
</head>
<body>

<div class="container">

    <?php if ($data['gambar'] && file_exists("uploads/" . $data['gambar'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['gambar']) ?>">
    <?php endif; ?>

    <h1><?= htmlspecialchars($data['nama_destinasi']) ?></h1>
    <div class="tag"><?= htmlspecialchars($data['kategori']) ?></div>

    <div class="desc">
        <?= nl2br(htmlspecialchars($data['detail'])) ?>
    </div>

    <a href="index1.php" class="back">← Kembali</a>

    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="favorit.php?add=<?= $data['id_destinasi'] ?>" class="back fav">❤️ Simpan Favorit</a>
    <?php endif; ?>

</div>

</body>
</html>

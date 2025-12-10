<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Tambah favorit
if (isset($_GET['add'])) {
    $id_dest = intval($_GET['add']);

    $cek = mysqli_query($conn, "SELECT * FROM favorit WHERE id_user=$user_id AND id_destinasi=$id_dest");
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($conn, "INSERT INTO favorit (id_user, id_destinasi) VALUES ($user_id, $id_dest)");
    }

    header("Location: favorit.php");
    exit;
}

// Hapus favorit
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM favorit WHERE id_favorit=$id");
    header("Location: favorit.php");
    exit;
}

// Ambil favorit
$data = mysqli_query($conn, "
    SELECT f.id_favorit, d.* 
    FROM favorit f
    JOIN destinasi d ON f.id_destinasi = d.id_destinasi
    WHERE f.id_user = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Favorit Saya</title>
    <style>
        body{font-family:Arial;background:#f4f4f4}
        .box{max-width:900px;margin:30px auto;background:#fff;padding:20px;border-radius:8px}
        img{max-width:120px;border-radius:6px}
        table{width:100%;border-collapse:collapse}
        th,td{padding:10px;border:1px solid #ddd}
        th{background:#333;color:#fff}
        a{background:#333;color:#fff;padding:5px 8px;text-decoration:none;border-radius:4px}
    </style>
</head>
<body>

<div class="box">
    <h2>Favorit Saya</h2>
    <a href="index1.php">← Kembali</a>
    <br><br>

    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php if(mysqli_num_rows($data) == 0): ?>
            <tr><td colspan="3">Belum ada favorit</td></tr>
        <?php endif; ?>

        <?php while($row = mysqli_fetch_assoc($data)): ?>
        <tr>
            <td>
                <?php if($row['gambar']): ?>
                    <img src="uploads/<?= $row['gambar'] ?>">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['nama_destinasi']) ?></td>
            <td>
                <a href="?hapus=<?= $row['id_favorit'] ?>" style="background:red;">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>

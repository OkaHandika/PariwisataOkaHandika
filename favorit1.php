<?php
include 'koneksi.php';

// Hapus favorit
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM favorit WHERE id_favorit = $id");
    header("Location: favorit1.php");
    exit();
}

// Ambil data favorit
$query = mysqli_query($conn, "
    SELECT 
        favorit.id_favorit,
        user.username,
        destinasi.nama_destinasi
    FROM favorit
    JOIN user ON favorit.id_user = user.id_user
    JOIN destinasi ON favorit.id_destinasi = destinasi.id_destinasi
    ORDER BY favorit.id_favorit DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Favorit - Admin Wisata</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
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
            max-width: 900px;
        }
        h2 {
            margin-top: 0;
        }
        table {
            margin-top: 20px;
            border-collapse: collapse;
            width: 100%;
            background: white;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: middle;
        }
        th {
            background-color: #333;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f5f5f5;
        }
        .actions a {
            text-decoration: none;
            font-weight: bold;
            color: red;
        }
        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <h3 style="text-align:center;">Admin Wisata</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="user.php">👤 User</a>
    <a href="kategori.php">📂 Kategori</a>
    <a href="wisata.php">🗺️ Wisata</a>
    <a href="favorit1.php">⭐ Favorit</a>
</aside>

<main class="main-content">
    <h2>Data Favorit User</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Destinasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($query)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['username']) ?></td>
                <td><?= htmlspecialchars($row['nama_destinasi']) ?></td>
                <td class="actions">
                    <a href="?delete=<?= $row['id_favorit'] ?>"
                       onclick="return confirm('Yakin ingin menghapus favorit ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</main>

</body>
</html>

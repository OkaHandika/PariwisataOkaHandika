<?php
include 'koneksi.php';

$msg = "";
$editMode = false;
$editId = 0;
$nama_kategori = "";

// Proses hapus kategori
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = $deleteId");
    if ($del) {
        header("Location: kategori.php");
        exit();
    } else {
        $msg = "❌ Gagal menghapus kategori: " . mysqli_error($conn);
    }
}

// Proses ambil data untuk edit
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editMode = true;
    $res = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori = $editId");
    if ($res && mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        $nama_kategori = $data['kategori'];
    } else {
        $msg = "❌ Data kategori tidak ditemukan.";
        $editMode = false;
    }
}

// Proses tambah / update kategori
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_kategori = trim($_POST['kategori']);
    $id_kategori = isset($_POST['id_kategori']) ? intval($_POST['id_kategori']) : 0;

    if (!empty($nama_kategori)) {
        if ($id_kategori > 0) {
            // Update
            $update = "UPDATE kategori SET kategori = '$nama_kategori' WHERE id_kategori = $id_kategori";
            if (mysqli_query($conn, $update)) {
                $msg = "✅ Kategori berhasil diperbarui.";
                $editMode = false;
                $nama_kategori = "";
            } else {
                $msg = "❌ Gagal memperbarui kategori: " . mysqli_error($conn);
            }
        } else {
            // Insert baru
            $insert = "INSERT INTO kategori (kategori) VALUES ('$nama_kategori')";
            if (mysqli_query($conn, $insert)) {
                $msg = "✅ Kategori berhasil ditambahkan.";
                $nama_kategori = "";
            } else {
                $msg = "❌ Gagal menambahkan kategori: " . mysqli_error($conn);
            }
        }
    } else {
        $msg = "⚠️ Nama kategori tidak boleh kosong.";
    }
}

// Ambil semua kategori dari database
$query = "SELECT * FROM kategori ORDER BY id_kategori ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kategori - Admin Wisata</title>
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

        form label {
            display: block;
            margin: 8px 0 4px;
            font-weight: bold;
        }

        form input[type="text"],
        form select,
        form input[type="file"] {
            padding: 6px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            margin-top: 10px;
            padding: 8px 15px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        button:hover {
            background: #555;
        }

        .msg {
            margin: 10px 0;
            color: green;
            font-weight: bold;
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
            margin-right: 8px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        .actions a.delete {
            color: red;
        }

        .cancel-edit {
            margin-left: 10px;
            padding: 8px 15px;
            background: #777;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            text-decoration: none;
        }

        .cancel-edit:hover {
            background: #555;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <h3 style="text-align:center;">Admin Wisata</h3>
    <a href="index.php">🏠 Dashboard</a>
    <a href="user.php">👤 User</a>
    <a href="kategori.php">📂 Kategori</a>
    <a href="wisata.php">🗺️ Wisata</a>
    <a href="favorit1.php">⭐ Favorit</a>
</div>

<div class="main-content">
    <h2><?= $editMode ? "Edit Kategori" : "Tambah Kategori" ?></h2>

    <?php if ($msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <input type="hidden" name="id_kategori" value="<?= $editMode ? $editId : 0 ?>">

        <label for="kategori">Nama Kategori:</label>
        <input type="text" name="kategori" id="kategori" value="<?= htmlspecialchars($nama_kategori) ?>" required>

        <br>
        <button type="submit"><?= $editMode ? "Update Kategori" : "Tambah Kategori" ?></button>
        <?php if ($editMode): ?>
            <a href="kategori.php" class="cancel-edit">Batal Edit</a>
        <?php endif; ?>
    </form>

    <h3>Daftar Kategori</h3>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
                <td><?= $row['id_kategori'] ?></td>
                <td><?= htmlspecialchars($row['kategori']) ?></td>
                <td class="actions">
                    <a href="?edit=<?= $row['id_kategori'] ?>">Edit</a>
                    <a href="?delete=<?= $row['id_kategori'] ?>" class="delete" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>

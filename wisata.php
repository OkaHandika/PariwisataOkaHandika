<?php
include 'koneksi.php';

$msg = "";
$editMode = false;
$editId = 0;
$nama = "";
$detail = "";
$id_kategori = "";
$current_gambar = "";

// ======================
// PROSES HAPUS
// ======================
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);

    $imgQuery = mysqli_query($conn, "SELECT gambar FROM destinasi WHERE id_destinasi = $deleteId");
    if ($imgQuery && mysqli_num_rows($imgQuery) > 0) {
        $imgData = mysqli_fetch_assoc($imgQuery);
        if ($imgData['gambar'] && file_exists("uploads/" . $imgData['gambar'])) {
            unlink("uploads/" . $imgData['gambar']);
        }
    }

    mysqli_query($conn, "DELETE FROM destinasi WHERE id_destinasi = $deleteId");
    header("Location: wisata.php");
    exit();
}

// ======================
// PROSES EDIT (AMBIL DATA)
// ======================
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editMode = true;
    $res = mysqli_query($conn, "SELECT * FROM destinasi WHERE id_destinasi = $editId");
    if ($res && mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        $nama = $data['nama_destinasi'];
        $detail = $data['detail'];
        $id_kategori = $data['id_kategori'];
        $current_gambar = $data['gambar'];
    } else {
        $msg = "Data tidak ditemukan.";
        $editMode = false;
    }
}

// ======================
// PROSES TAMBAH / UPDATE
// ======================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama_destinasi']);
    $detail = trim($_POST['detail']);
    $id_kategori = intval($_POST['id_kategori']);

    $gambar = $_FILES['gambar']['name'] ?? '';
    $tmp_name = $_FILES['gambar']['tmp_name'] ?? '';
    $folder = "uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $id = isset($_POST['id_destinasi']) ? intval($_POST['id_destinasi']) : 0;

    if ($gambar != "") {
        $path = $folder . basename($gambar);
        if (move_uploaded_file($tmp_name, $path)) {
            if ($editMode && $current_gambar && file_exists($folder . $current_gambar)) {
                unlink($folder . $current_gambar);
            }
            $gambarDb = "'$gambar'";
        } else {
            $msg = "Gagal upload gambar!";
            $gambarDb = $editMode ? "'$current_gambar'" : "NULL";
        }
    } else {
        $gambarDb = $editMode ? "'$current_gambar'" : "NULL";
    }

    if (!$msg) {
        if ($editMode && $id > 0) {
            $sql = "UPDATE destinasi 
                    SET nama_destinasi='$nama', 
                        detail='$detail', 
                        id_kategori=$id_kategori, 
                        gambar=$gambarDb 
                    WHERE id_destinasi=$id";

            if (mysqli_query($conn, $sql)) {
                header("Location: wisata.php");
                exit();
            } else {
                $msg = "Error update: " . mysqli_error($conn);
            }
        } else {
            $sql = "INSERT INTO destinasi (nama_destinasi, detail, id_kategori, gambar) 
                    VALUES ('$nama', '$detail', $id_kategori, $gambarDb)";

            if (mysqli_query($conn, $sql)) {
                $msg = "✅ Destinasi berhasil ditambahkan.";
                $nama = "";
                $detail = "";
                $id_kategori = "";
                $current_gambar = "";
            } else {
                $msg = "❌ Gagal tambah: " . mysqli_error($conn);
            }
        }
    }
}

// ======================
// AMBIL DATA KATEGORI
// ======================
$kategoriQuery = mysqli_query($conn, "SELECT * FROM kategori ORDER BY kategori ASC");

// ======================
// AMBIL DATA DESTINASI
// ======================
$destinasiQuery = mysqli_query($conn, "
    SELECT d.id_destinasi, d.nama_destinasi, d.detail, d.gambar, k.kategori 
    FROM destinasi d 
    JOIN kategori k ON d.id_kategori = k.id_kategori 
    ORDER BY d.id_destinasi ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Manajemen Destinasi - Admin Wisata</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f9f9f9; color:#333; }
        .sidebar { width:200px; background:#333; color:white; height:100vh; position:fixed; top:0; left:0; padding-top:20px; }
        .sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; }
        .sidebar a:hover { background:#555; }
        .main-content { margin-left:200px; padding:20px; max-width:1000px; }
        form label { display:block; margin:8px 0 4px; font-weight:bold; }
        form input[type="text"], form select, form textarea, form input[type="file"] {
            padding:6px; width:320px; border:1px solid #ccc; border-radius:4px;
        }
        form textarea { resize:vertical; }
        button { margin-top:10px; padding:8px 15px; background:#333; color:white; border:none; border-radius:4px; cursor:pointer; }
        button:hover { background:#555; }
        .msg { margin:10px 0; color:green; font-weight:bold; }
        table { margin-top:20px; border-collapse:collapse; width:100%; background:white; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
        th, td { border:1px solid #ddd; padding:10px; text-align:left; vertical-align:top; }
        th { background:#333; color:white; }
        tr:nth-child(even) { background:#f5f5f5; }
        img { max-width:120px; border-radius:4px; }
        .actions a { margin-right:10px; font-weight:bold; text-decoration:none; }
        .actions a.delete { color:red; }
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
    <h2><?= $editMode ? "Edit Destinasi" : "Tambah Destinasi" ?></h2>

    <?php if ($msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_destinasi" value="<?= $editId ?>">

        <label>Nama Destinasi:</label>
        <input type="text" name="nama_destinasi" value="<?= htmlspecialchars($nama) ?>" required>

        <label>Deskripsi / Detail:</label>
        <textarea name="detail" rows="4" required><?= htmlspecialchars($detail) ?></textarea>

        <label>Kategori:</label>
        <select name="id_kategori" required>
            <option value="" disabled <?= !$id_kategori ? "selected" : "" ?>>-- Pilih Kategori --</option>
            <?php while ($kat = mysqli_fetch_assoc($kategoriQuery)): ?>
                <option value="<?= $kat['id_kategori'] ?>" <?= $id_kategori == $kat['id_kategori'] ? "selected" : "" ?>>
                    <?= htmlspecialchars($kat['kategori']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Gambar:</label>
        <input type="file" name="gambar" accept="image/*">

        <?php if ($editMode && $current_gambar): ?>
            <p>Gambar Saat Ini:</p>
            <img src="uploads/<?= htmlspecialchars($current_gambar) ?>">
        <?php endif; ?>

        <button type="submit"><?= $editMode ? "Update" : "Tambah" ?></button>
        <?php if ($editMode): ?>
            <a href="wisata.php" style="margin-left:10px;">Batal</a>
        <?php endif; ?>
    </form>

    <h3>Daftar Destinasi</h3>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Kategori</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($destinasiQuery)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_destinasi']) ?></td>
                    <td><?= htmlspecialchars($row['detail']) ?></td>
                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                    <td>
                        <?php if ($row['gambar'] && file_exists("uploads/" . $row['gambar'])): ?>
                            <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>">
                        <?php else: ?>
                            <em>Tidak ada gambar</em>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <a href="?edit=<?= $row['id_destinasi'] ?>">Edit</a>
                        <a href="?delete=<?= $row['id_destinasi'] ?>" class="delete" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>

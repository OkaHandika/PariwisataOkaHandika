<?php
include 'koneksi.php';

// Inisialisasi pesan
$msg = "";
$editMode = false;
$editId = 0;
$username = "";
$password = "";
$email = "";
$birth_date = "";

// Hapus user
if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $del = mysqli_query($conn, "DELETE FROM user WHERE id_user = $deleteId");
    if ($del) {
        header("Location: user.php");
        exit();
    } else {
        $msg = "❌ Gagal menghapus user: " . mysqli_error($conn);
    }
}

// Ambil data untuk edit
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editMode = true;
    $res = mysqli_query($conn, "SELECT * FROM user WHERE id_user = $editId");
    if ($res && mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        $username = $data['username'];
        $email = $data['email'];
        $birth_date = $data['birth_date'];
        // password tidak ditampilkan
    } else {
        $msg = "❌ Data user tidak ditemukan.";
        $editMode = false;
    }
}

// Tambah / Update user
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $birth_date = trim($_POST['birth_date']);
    $password = trim($_POST['password']);
    $id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;

    if (!empty($username) && !empty($email) && !empty($birth_date)) {
        if ($id_user > 0 && $editMode) {
            // Update user (tanpa ubah password)
            $update = "UPDATE user SET username='$username', email='$email', birth_date='$birth_date' WHERE id_user=$id_user";
            if (mysqli_query($conn, $update)) {
                $msg = "✅ User berhasil diperbarui.";
                $editMode = false;
                $username = $email = $birth_date = "";
            } else {
                $msg = "❌ Gagal update user: " . mysqli_error($conn);
            }
        } else {
            // Tambah user baru
            if (empty($password)) {
                $msg = "⚠️ Password tidak boleh kosong untuk user baru.";
            } else {
                $hashedPass = password_hash($password, PASSWORD_DEFAULT);
                $insert = "INSERT INTO user (username, password, email, birth_date) 
                           VALUES ('$username', '$hashedPass', '$email', '$birth_date')";
                if (mysqli_query($conn, $insert)) {
                    $msg = "✅ User berhasil ditambahkan.";
                    $username = $email = $birth_date = "";
                } else {
                    $msg = "❌ Gagal tambah user: " . mysqli_error($conn);
                }
            }
        }
    } else {
        $msg = "⚠️ Semua field wajib diisi.";
    }
}

// Ambil semua data user
$result = mysqli_query($conn, "SELECT * FROM user ORDER BY id_user ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Manajemen User - Admin Wisata</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
        form input {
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
            border-radius: 4px;
            text-decoration: none;
        }
        .cancel-edit:hover {
            background: #555;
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
        <h2><?= $editMode ? "Edit User" : "Tambah User" ?></h2>

        <?php if ($msg): ?>
            <p class="msg"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="id_user" value="<?= $editMode ? $editId : 0 ?>">

            <label for="username">Username:</label>
            <input type="text" name="username" id="username" required value="<?= htmlspecialchars($username) ?>">

            <?php if (!$editMode): ?>
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            <?php endif; ?>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required value="<?= htmlspecialchars($email) ?>">

            <label for="birth_date">Tanggal Lahir:</label>
            <input type="date" name="birth_date" id="birth_date" required value="<?= htmlspecialchars($birth_date) ?>">

            <button type="submit"><?= $editMode ? "Update" : "Tambah" ?></button>
            <?php if ($editMode): ?>
                <a href="user.php" class="cancel-edit">Batal Edit</a>
            <?php endif; ?>
        </form>

        <h3>Daftar User</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Tanggal Lahir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id_user'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['birth_date']) ?></td>
                        <td class="actions">
                            <a href="?edit=<?= $row['id_user'] ?>">Edit</a>
                            <a href="?delete=<?= $row['id_user'] ?>" class="delete" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>

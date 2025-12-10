<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel Wisata</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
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
        }

        h2 {
            margin-top: 0;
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
</div>
</body>
</html>
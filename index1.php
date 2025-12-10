<?php
include 'koneksi.php';
session_start();

$user_id = $_SESSION['user_id'] ?? 0;

// Ambil filter kategori dari URL
$filter_kat = $_GET['kategori'] ?? '';

// Query database
if ($filter_kat != '') {
    $safe_kat = mysqli_real_escape_string($conn, $filter_kat);
    $data = mysqli_query($conn, "
        SELECT d.*, k.kategori 
        FROM destinasi d
        JOIN kategori k ON d.id_kategori = k.id_kategori
        WHERE k.kategori = '$safe_kat'
        ORDER BY d.id_destinasi DESC
    ");
} else {
    $data = mysqli_query($conn, "
        SELECT d.*, k.kategori 
        FROM destinasi d
        JOIN kategori k ON d.id_kategori = k.id_kategori
        ORDER BY d.id_destinasi DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wisata</title>
    <style>
        body {margin:0;font-family:Arial;background:#f4f4f4;}
        header {
            background:#333;
            color:white;
            padding:15px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .top-bar {
            background:#fff;
            padding:15px;
            text-align:center;
        }
        .search input {
            padding:10px;
            width:250px;
            border-radius:8px;
            border:1px solid #ccc;
            outline:none;
        }
        .kategori {
            margin-top:12px;
        }
        .kategori a {
            display:inline-block;
            margin:4px;
            padding:6px 15px;
            background:#ddd;
            color:#333;
            text-decoration:none;
            border-radius:20px;
            font-size:14px;
        }
        .kategori a.active {
            background:#333;
            color:white;
        }
        .container {
            padding:20px;
            max-width:1100px;
            margin:auto;
            display:grid;
            grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
            gap:20px;
        }
        .card {
            background:white;
            padding:15px;
            border-radius:10px;
            box-shadow:0 2px 5px rgba(0,0,0,.2);
        }
        img {
            width:100%;
            height:180px;
            object-fit:cover;
            border-radius:5px;
        }
        a.btn {
            display:inline-block;
            margin-top:8px;
            padding:6px 12px;
            background:#333;
            color:white;
            text-decoration:none;
            border-radius:4px;
            font-size:14px;
        }
        .fav { background:#e91e63; }
        .empty {
            grid-column:1/-1;
            text-align:center;
            color:#777;
        }
    </style>
</head>
<body>

<header>
    <div><b>Wisata Jawa Tengah</b></div>
    <div>
        <?php if($user_id): ?>
            Hai, <?= $_SESSION['username'] ?> |
            <a href="favorit.php" style="color:white;">❤️ Favorit</a> |
            <a href="logout.php" style="color:white;">Logout</a>
        <?php else: ?>
            <a href="login.php" style="color:white;">Login</a> |
            <a href="register.php" style="color:white;">Register</a>
        <?php endif; ?>
    </div>
</header>

<!-- Search & Filter -->
<div class="top-bar">
    <div class="search">
        <input type="text" id="searchBox" placeholder="Cari wisata..." autocomplete="off">
    </div>

    <div class="kategori">
        <?php
        $katList = ['Gunung','Pantai','Alam','Budaya'];
        foreach($katList as $kat):
            $active = ($filter_kat == $kat) ? 'active' : '';
        ?>
            <a href="?kategori=<?= $kat ?>" class="<?= $active ?>">
                <?= $kat ?>
            </a>
        <?php endforeach; ?>
        <a href="index1.php">Semua</a>
    </div>
</div>

<!-- Data Wisata -->
<div class="container" id="wisataContainer">
    <?php if(mysqli_num_rows($data) == 0): ?>
        <div class="empty">Data tidak ditemukan</div>
    <?php endif; ?>

    <?php while($row = mysqli_fetch_assoc($data)): ?>
        <div class="card">
            <?php if($row['gambar']): ?>
                <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>">
            <?php endif; ?>

            <h3><?= htmlspecialchars($row['nama_destinasi']) ?></h3>
            <small><?= htmlspecialchars($row['kategori']) ?></small>

            <p><?= substr(htmlspecialchars($row['detail']),0,80) ?>...</p>

            <a href="detail.php?id=<?= $row['id_destinasi'] ?>" class="btn">Detail</a>

            <?php if($user_id): ?>
                <a href="favorit.php?add=<?= $row['id_destinasi'] ?>" class="btn fav">❤️ Favorit</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<!-- Realtime Search Script -->
<script>
const searchBox = document.getElementById("searchBox");
const cards = document.querySelectorAll(".card");

searchBox.addEventListener("input", function () {
    let keyword = this.value.toLowerCase();

    cards.forEach(card => {
        let title = card.querySelector("h3").textContent.toLowerCase();
        let kategori = card.querySelector("small").textContent.toLowerCase();

        if (title.includes(keyword) || kategori.includes(keyword)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
});
</script>

</body>
</html>

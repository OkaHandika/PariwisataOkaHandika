<?php
include 'koneksi.php';

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $birth    = $_POST['birth_date'];

    if ($username && $email && $password) {
        $passHash = password_hash($password, PASSWORD_DEFAULT);

        $cek = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $msg = "❌ Email sudah terdaftar!";
        } else {
            mysqli_query($conn, "INSERT INTO user (username,email,password,birth_date) 
                VALUES ('$username','$email','$passHash','$birth')");
            $msg = "✅ Registrasi berhasil! Silakan login.";
        }
    } else {
        $msg = "❌ Semua wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body{font-family:Arial;background:#f4f4f4;}
        .box {
            width:350px;margin:60px auto;background:white;
            padding:20px;border-radius:8px;text-align:center;
        }
        input {
            width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:4px;
        }
        button {
            width:100%;padding:10px;background:#333;color:white;border:none;border-radius:4px;
        }
        a { display:block;margin-top:10px;color:#333;text-decoration:none; }
    </style>
</head>
<body>
<div class="box">
    <h2>Register</h2>
    <?= $msg ? "<p>$msg</p>" : "" ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="date" name="birth_date" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Daftar</button>
    </form>
    <a href="login.php">Sudah punya akun? Login</a>
    <a href="index1.php">kembali keberanda</a>
</div>
</body>
</html>

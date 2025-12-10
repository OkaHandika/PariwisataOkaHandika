<?php
include 'koneksi.php';
session_start();

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
    $data = mysqli_fetch_assoc($q);

    if ($data && password_verify($pass, $data['password'])) {
        $_SESSION['user_id'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        header("Location: index1.php");
        exit;
    } else {
        $msg = "❌ Email atau password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
    <h2>Login</h2>
    <?= $msg ? "<p>$msg</p>" : "" ?>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button>Login</button>
    </form>
    <a href="register.php">Belum punya akun?</a>
    <a href="index1.php">kembali keberanda</a>
</div>
</body>
</html>

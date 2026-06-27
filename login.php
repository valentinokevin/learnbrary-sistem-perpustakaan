<?php
session_start();
require "config/koneksi.php";

if (isset($_SESSION["role"])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST["username"]);
    $password = $_POST["password"];

    // 1. Cek kredensial pada tabel admin
    $cek = mysqli_query($koneksi, "SELECT * FROM admin WHERE username = '$username'");
    if ($admin = mysqli_fetch_assoc($cek)) {
        if (password_verify($password, $admin["password"])) {
            $_SESSION["role"] = "admin";
            $_SESSION["id"]   = $admin["id_admin"];
            $_SESSION["nama"] = $admin["nama_admin"];
            header("Location: dashboard.php");
            exit;
        }
    }

    // 2. Cek kredensial pada tabel anggota (login via email)
    $cek = mysqli_query($koneksi, "SELECT * FROM anggota WHERE email = '$username'");
    if ($anggota = mysqli_fetch_assoc($cek)) {
        if (password_verify($password, $anggota["password"])) {
            $_SESSION["role"] = "anggota";
            $_SESSION["id"]   = $anggota["id_anggota"];
            $_SESSION["nama"] = $anggota["nama_anggota"];
            header("Location: dashboard.php");
            exit;
        }
    }

    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Learnbrary</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrap">
    <div class="card login-card">
        <p class="brand">Learnbrary</p>
        <p class="row-sub" style="margin:0 0 20px;">Masuk untuk melanjutkan</p>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php } ?>

        <form method="POST" action="login.php">
            <label>Username / Email</label>
            <input type="text" name="username" required autofocus>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        </form>
    </div>
</div>
</body>
</html>
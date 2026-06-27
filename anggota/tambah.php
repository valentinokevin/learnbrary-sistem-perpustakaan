<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "anggota";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = mysqli_real_escape_string($koneksi, $_POST["id_anggota"]);
    $nama      = mysqli_real_escape_string($koneksi, $_POST["nama_anggota"]);
    $email     = mysqli_real_escape_string($koneksi, $_POST["email"]);
    $password  = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $telepon   = mysqli_real_escape_string($koneksi, $_POST["no_telepon"]);
    $alamat    = mysqli_real_escape_string($koneksi, $_POST["alamat"]);

    $query = "INSERT INTO anggota (id_anggota, nama_anggota, email, password, no_telepon, alamat)
              VALUES ('$id', '$nama', '$email', '$password', '$telepon', '$alamat')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?status=sukses");
        exit;
    }
    $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
}
require "../layout/header.php";
?>
<h1 class="page-title">Tambah anggota</h1>
<div class="card" style="max-width:480px;">
    <?php if ($error) { ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>
    <form method="POST">
        <label>ID Anggota</label>
        <input type="text" name="id_anggota" required>
        <label>Nama</label>
        <input type="text" name="nama_anggota" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password awal</label>
        <input type="password" name="password" required>
        <label>No. telepon</label>
        <input type="text" name="no_telepon">
        <label>Alamat</label>
        <textarea name="alamat" rows="3"></textarea>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-outline">Batal</a>
    </form>
</div>
<?php require "../layout/footer.php"; ?>
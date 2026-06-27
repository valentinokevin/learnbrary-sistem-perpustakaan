<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "anggota";

$id = mysqli_real_escape_string($koneksi, $_GET["id"]);
$a = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota='$id'"));
if (!$a) { header("Location: index.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama    = mysqli_real_escape_string($koneksi, $_POST["nama_anggota"]);
    $email   = mysqli_real_escape_string($koneksi, $_POST["email"]);
    $telepon = mysqli_real_escape_string($koneksi, $_POST["no_telepon"]);
    $alamat  = mysqli_real_escape_string($koneksi, $_POST["alamat"]);

    mysqli_query($koneksi, "UPDATE anggota SET nama_anggota='$nama', email='$email',
        no_telepon='$telepon', alamat='$alamat' WHERE id_anggota='$id'");
    header("Location: index.php?status=sukses");
    exit;
}
require "../layout/header.php";
?>
<h1 class="page-title">Edit anggota</h1>
<div class="card" style="max-width:480px;">
    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama_anggota" value="<?= htmlspecialchars($a['nama_anggota']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($a['email']) ?>" required>
        <label>No. telepon</label>
        <input type="text" name="no_telepon" value="<?= htmlspecialchars($a['no_telepon']) ?>">
        <label>Alamat</label>
        <textarea name="alamat" rows="3"><?= htmlspecialchars($a['alamat']) ?></textarea>
        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        <a href="index.php" class="btn btn-outline">Batal</a>
    </form>
</div>
<?php require "../layout/footer.php"; ?>
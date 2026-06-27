<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "buku";
$error = "";

$id_buku = mysqli_real_escape_string($koneksi, $_GET["id"]);
$buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku='$id_buku'"));
if (!$buku) { header("Location: index.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul     = mysqli_real_escape_string($koneksi, $_POST["judul_buku"]);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST["pengarang"]);
    $penerbit  = mysqli_real_escape_string($koneksi, $_POST["penerbit"]);
    $kategori  = mysqli_real_escape_string($koneksi, $_POST["kategori"]);
    $stok      = (int) $_POST["stok"];

    mysqli_query($koneksi, "UPDATE buku SET judul_buku='$judul', pengarang='$pengarang',
        penerbit='$penerbit', kategori='$kategori', stok=$stok WHERE id_buku='$id_buku'");
    header("Location: index.php?status=sukses");
    exit;
}
require "../layout/header.php";
?>
<h1 class="page-title">Edit buku</h1>
<div class="card" style="max-width:480px;">
    <form method="POST">
        <label>Judul buku</label>
        <input type="text" name="judul_buku" value="<?= htmlspecialchars($buku['judul_buku']) ?>" required>
        <label>Pengarang</label>
        <input type="text" name="pengarang" value="<?= htmlspecialchars($buku['pengarang']) ?>">
        <label>Penerbit</label>
        <input type="text" name="penerbit" value="<?= htmlspecialchars($buku['penerbit']) ?>">
        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= htmlspecialchars($buku['kategori']) ?>">
        <label>Stok</label>
        <input type="number" name="stok" value="<?= $buku['stok'] ?>" required>
        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        <a href="index.php" class="btn btn-outline">Batal</a>
    </form>
</div>
<?php require "../layout/footer.php"; ?>
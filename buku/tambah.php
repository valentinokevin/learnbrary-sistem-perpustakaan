<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "buku";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_buku   = mysqli_real_escape_string($koneksi, $_POST["id_buku"]);
    $judul     = mysqli_real_escape_string($koneksi, $_POST["judul_buku"]);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST["pengarang"]);
    $penerbit  = mysqli_real_escape_string($koneksi, $_POST["penerbit"]);
    $kategori  = mysqli_real_escape_string($koneksi, $_POST["kategori"]);
    $stok      = (int) $_POST["stok"];

    $query = "INSERT INTO buku (id_buku, judul_buku, pengarang, penerbit, kategori, stok)
              VALUES ('$id_buku', '$judul', '$pengarang', '$penerbit', '$kategori', $stok)";

    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?status=sukses");
        exit;
    }
    $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
}
require "../layout/header.php";
?>
<h1 class="page-title">Tambah buku</h1>
<p class="page-subtitle">Isi data buku baru.</p>

<div class="card" style="max-width:480px;">
    <?php if ($error) { ?><div class="alert alert-danger"><?= $error ?></div><?php } ?>
    <form method="POST">
        <label>ID Buku</label>
        <input type="text" name="id_buku" required>
        <label>Judul buku</label>
        <input type="text" name="judul_buku" required>
        <label>Pengarang</label>
        <input type="text" name="pengarang">
        <label>Penerbit</label>
        <input type="text" name="penerbit">
        <label>Kategori</label>
        <input type="text" name="kategori">
        <label>Stok</label>
        <input type="number" name="stok" value="0" required>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-outline">Batal</a>
    </form>
</div>
<?php require "../layout/footer.php"; ?>
<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "buku";

$cari = isset($_GET["cari"]) ? mysqli_real_escape_string($koneksi, $_GET["cari"]) : "";
$query = "SELECT * FROM buku WHERE judul_buku LIKE '%$cari%' OR pengarang LIKE '%$cari%' ORDER BY judul_buku";
$result = mysqli_query($koneksi, $query);

require "../layout/header.php";
?>
<h1 class="page-title">Data buku</h1>
<p class="page-subtitle">Kelola koleksi buku perpustakaan.</p>

<?php if (isset($_GET["status"]) && $_GET["status"]=="sukses") { ?>
    <div class="alert alert-success">Data buku berhasil disimpan.</div>
<?php } ?>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="cari" placeholder="Cari judul atau pengarang..." value="<?= htmlspecialchars($cari) ?>">
        <button class="btn btn-outline" type="submit">Cari</button>
        <a href="tambah.php" class="btn btn-primary" style="margin-left:auto;">+ Tambah buku</a>
    </form>

    <table class="table-simple">
        <tr><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Stok</th><th></th></tr>
        <?php while ($buku = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($buku["judul_buku"]) ?></td>
            <td><?= htmlspecialchars($buku["pengarang"]) ?></td>
            <td><?= htmlspecialchars($buku["kategori"]) ?></td>
            <td><?= $buku["stok"] ?></td>
            <td>
                <a href="edit.php?id=<?= $buku['id_buku'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $buku['id_buku'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php require "../layout/footer.php"; ?>
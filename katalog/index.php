<?php
session_start();
require "../config/koneksi.php";
if (!isset($_SESSION["role"])) { header("Location: ../login.php"); exit; }
$current = "katalog";

$cari = isset($_GET["cari"]) ? mysqli_real_escape_string($koneksi, $_GET["cari"]) : "";
$result = mysqli_query($koneksi, "SELECT * FROM buku
    WHERE judul_buku LIKE '%$cari%' OR pengarang LIKE '%$cari%' ORDER BY judul_buku");

require "../layout/header.php";
?>
<h1 class="page-title">Katalog buku</h1>
<p class="page-subtitle">Cari dan ajukan peminjaman buku.</p>

<?php if (isset($_GET["msg"])) {
    $pesan = $_GET["msg"]=="diajukan" ? "Pengajuan peminjaman berhasil dikirim, menunggu konfirmasi admin." : "Stok buku sedang kosong.";
    $kelas = $_GET["msg"]=="diajukan" ? "alert-success" : "alert-danger";
    echo "<div class='alert $kelas'>$pesan</div>";
} ?>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="cari" placeholder="Cari judul atau pengarang..." value="<?= htmlspecialchars($cari) ?>">
        <button class="btn btn-outline" type="submit">Cari</button>
    </form>

    <?php while ($b = mysqli_fetch_assoc($result)) { ?>
    <div class="row-item">
        <div class="row-text">
            <p class="row-title"><?= htmlspecialchars($b["judul_buku"]) ?></p>
            <p class="row-sub"><?= htmlspecialchars($b["pengarang"]) ?> &middot; Stok: <?= $b["stok"] ?></p>
        </div>
        <?php if ($_SESSION["role"]=="anggota") { ?>
            <form method="POST" action="../peminjaman/ajukan.php" class="row-actions"
                onsubmit="return confirm('Apakah Anda ingin mengajukan peminjaman buku ini?')">
                <input type="hidden" name="id_buku" value="<?= $b['id_buku'] ?>">
                <button type="submit" class="btn btn-primary btn-sm" <?= $b['stok']<1 ? "disabled" : "" ?>>
                    <?= $b['stok']<1 ? "Stok kosong" : "Ajukan pinjam" ?>
                </button>
            </form>
        <?php } ?>
    </div>
    <?php } ?>
</div>
<?php require "../layout/footer.php"; ?>
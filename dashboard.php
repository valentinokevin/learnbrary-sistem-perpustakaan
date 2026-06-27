<?php
session_start();
require "config/koneksi.php";
if (!isset($_SESSION["role"])) { header("Location: login.php"); exit; }

$current = "dashboard";

if ($_SESSION["role"] == "admin") {
    $menunggu = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COUNT(*) AS jml FROM transaksi_peminjaman WHERE status_transaksi='Menunggu Konfirmasi'"))["jml"];
    $dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COUNT(*) AS jml FROM transaksi_peminjaman WHERE status_transaksi='Dipinjam'"))["jml"];
    $terlambat = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COUNT(*) AS jml FROM transaksi_peminjaman WHERE status_transaksi='Dipinjam' AND tanggal_jatuh_tempo < CURDATE()"))["jml"];
    $total_denda = mysqli_fetch_assoc(mysqli_query($koneksi,
        "SELECT COALESCE(SUM(denda),0) AS jml FROM transaksi_peminjaman"))["jml"];
}

require "layout/header.php";
?>

<?php if ($_SESSION["role"] == "admin") { ?>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Ringkasan aktivitas perpustakaan hari ini.</p>

    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-label">Menunggu konfirmasi</p>
            <p class="stat-value"><?= $menunggu ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Sedang dipinjam</p>
            <p class="stat-value"><?= $dipinjam ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Terlambat</p>
            <p class="stat-value"><?= $terlambat ?></p>
        </div>
        <div class="stat-card">
            <p class="stat-label">Total denda terkumpul</p>
            <p class="stat-value"><?= rupiah($total_denda) ?></p>
        </div>
    </div>

    <div class="card">
        <p class="row-title" style="margin-bottom:10px;">Menu cepat</p>
        <a href="peminjaman/index.php" class="btn btn-outline btn-sm" style="margin-right:8px;">Konfirmasi peminjaman</a>
        <a href="pengembalian/index.php" class="btn btn-outline btn-sm" style="margin-right:8px;">Konfirmasi pengembalian</a>
        <a href="buku/index.php" class="btn btn-outline btn-sm">Kelola data buku</a>
    </div>

<?php } else {
    $id_anggota = $_SESSION["id"];
    $pinjaman = mysqli_query($koneksi, "
        SELECT t.*, b.judul_buku FROM transaksi_peminjaman t
        JOIN buku b ON t.id_buku = b.id_buku
        WHERE t.id_anggota = '$id_anggota' AND t.status_transaksi IN ('Menunggu Konfirmasi','Dipinjam')
        ORDER BY t.tanggal_pinjam DESC");
?>
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Buku yang sedang kamu pinjam.</p>

    <div class="card">
        <?php if (mysqli_num_rows($pinjaman) == 0) { ?>
            <p class="row-sub">Belum ada buku yang dipinjam. Yuk cari buku di Katalog.</p>
        <?php } else {
            while ($row = mysqli_fetch_assoc($pinjaman)) {
                [$label, $tipe] = status_pinjaman($row["status_transaksi"], $row["tanggal_jatuh_tempo"]);
        ?>
            <div class="row-item">
                <div class="row-text">
                    <p class="row-title"><?= htmlspecialchars($row["judul_buku"]) ?></p>
                    <p class="row-sub">Dipinjam <?= $row["tanggal_pinjam"] ?></p>
                </div>
                <div class="row-actions">
                    <span class="badge badge-<?= $tipe ?>"><?= $label ?></span>
                </div>
            </div>
        <?php } } ?>
    </div>
<?php } ?>

<?php require "layout/footer.php"; ?>
<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "laporan";

$total_buku    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) j FROM buku"))["j"];
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) j FROM anggota"))["j"];
$total_pinjam  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) j FROM transaksi_peminjaman"))["j"];
$total_denda   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COALESCE(SUM(denda),0) j FROM transaksi_peminjaman"))["j"];

require "../layout/header.php";
?>
<h1 class="page-title">Laporan</h1>
<p class="page-subtitle">Rekap data perpustakaan secara keseluruhan.</p>

<div class="stat-grid">
    <div class="stat-card"><p class="stat-label">Total buku</p><p class="stat-value"><?= $total_buku ?></p></div>
    <div class="stat-card"><p class="stat-label">Total anggota</p><p class="stat-value"><?= $total_anggota ?></p></div>
    <div class="stat-card"><p class="stat-label">Total transaksi</p><p class="stat-value"><?= $total_pinjam ?></p></div>
    <div class="stat-card"><p class="stat-label">Total denda</p><p class="stat-value"><?= rupiah($total_denda) ?></p></div>
</div>
<?php require "../layout/footer.php"; ?>
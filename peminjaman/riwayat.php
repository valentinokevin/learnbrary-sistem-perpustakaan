<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "anggota") { header("Location: ../login.php"); exit; }
$current = "riwayat";

$id_anggota = $_SESSION["id"];

$riwayat = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku FROM transaksi_peminjaman t
    JOIN buku b ON t.id_buku = b.id_buku
    WHERE t.id_anggota = '$id_anggota'
    ORDER BY t.tanggal_pinjam DESC");

$jumlah_riwayat = mysqli_num_rows($riwayat);

$total_denda = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT COALESCE(SUM(denda),0) AS j FROM transaksi_peminjaman
    WHERE id_anggota = '$id_anggota'"))["j"];

require "../layout/header.php";
?>
<h1 class="page-title">Histori & denda</h1>
<p class="page-subtitle">Riwayat peminjaman dan tagihan denda kamu.</p>

<div class="stat-grid" style="max-width:260px;">
    <div class="stat-card">
        <p class="stat-label">Total denda</p>
        <p class="stat-value"><?= rupiah($total_denda) ?></p>
    </div>
</div>

<div class="card">
    <?php if ($jumlah_riwayat == 0) { ?>
        <p class="row-sub">Belum ada riwayat peminjaman.</p>
    <?php } else { ?>
    <table class="table-simple">
        <tr>
            <th>Judul buku</th><th>Tgl pinjam</th><th>Jatuh tempo</th>
            <th>Tgl kembali</th><th>Status</th><th>Denda</th>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($riwayat)) {
            [$label, $tipe] = status_pinjaman($r["status_transaksi"], $r["tanggal_jatuh_tempo"]);
        ?>
        <tr>
            <td><?= htmlspecialchars($r["judul_buku"]) ?></td>
            <td><?= $r["tanggal_pinjam"] ?></td>
            <td><?= $r["tanggal_jatuh_tempo"] ?></td>
            <td><?= $r["tanggal_kembali"] ?: "-" ?></td>
            <td><span class="badge badge-<?= $tipe ?>"><?= $label ?></span></td>
            <td><?= rupiah($r["denda"]) ?></td>
        </tr>
        <?php } ?>
    </table>
    <?php } ?>
</div>
<?php require "../layout/footer.php"; ?>
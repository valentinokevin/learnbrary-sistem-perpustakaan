<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "peminjaman";

$result = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku, a.nama_anggota FROM transaksi_peminjaman t
    JOIN buku b ON t.id_buku = b.id_buku
    JOIN anggota a ON t.id_anggota = a.id_anggota
    WHERE t.status_transaksi IN ('Menunggu Konfirmasi','Dipinjam')
    ORDER BY t.status_transaksi='Menunggu Konfirmasi' DESC, t.tanggal_jatuh_tempo ASC");

require "../layout/header.php";
?>
<h1 class="page-title">Peminjaman</h1>
<p class="page-subtitle">Konfirmasi pengajuan dan pantau status pinjaman aktif.</p>

<?php if (isset($_GET["status"])) { ?><div class="alert alert-success">Transaksi berhasil diproses.</div><?php } ?>

<div class="card">
    <?php while ($t = mysqli_fetch_assoc($result)) {
        [$label, $tipe] = status_pinjaman($t["status_transaksi"], $t["tanggal_jatuh_tempo"]);
        $denda_live = ($t["status_transaksi"] == "Dipinjam") ? hitung_denda_live($t["tanggal_jatuh_tempo"]) : 0;
    ?>
    <div class="row-item">
        <div class="row-text">
            <p class="row-title"><?= htmlspecialchars($t["judul_buku"]) ?></p>
            <p class="row-sub"><?= htmlspecialchars($t["nama_anggota"]) ?> (<?= $t["id_anggota"] ?>)</p>
        </div>
        <div class="row-actions">
            <?php if ($denda_live > 0) { ?>
                <span class="badge badge-danger">Denda <?= rupiah($denda_live) ?></span>
            <?php } ?>
            <span class="badge badge-<?= $tipe ?>"><?= $label ?></span>
            <?php if ($t["status_transaksi"] == "Menunggu Konfirmasi") { ?>
                <a href="konfirmasi.php?id=<?= $t['id_transaksi'] ?>&aksi=setuju" class="btn btn-primary btn-sm">Setuju</a>
                <a href="konfirmasi.php?id=<?= $t['id_transaksi'] ?>&aksi=tolak" class="btn btn-danger btn-sm">Tolak</a>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
</div>
<?php require "../layout/footer.php"; ?>
<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "pengembalian";

$result = mysqli_query($koneksi, "
    SELECT t.*, b.judul_buku, a.nama_anggota FROM transaksi_peminjaman t
    JOIN buku b ON t.id_buku = b.id_buku
    JOIN anggota a ON t.id_anggota = a.id_anggota
    WHERE t.status_transaksi = 'Dipinjam'
    ORDER BY t.tanggal_jatuh_tempo ASC");

require "../layout/header.php";
?>
<h1 class="page-title">Pengembalian</h1>
<p class="page-subtitle">Konfirmasi buku yang dikembalikan secara fisik.</p>

<?php if (isset($_GET["status"])) {
    $denda = (int) ($_GET["denda"] ?? 0);
    echo "<div class='alert alert-success'>Pengembalian berhasil dikonfirmasi" .
         ($denda > 0 ? ", denda " . rupiah($denda) : ", tidak ada denda") . ".</div>";
} ?>

<div class="card">
    <?php while ($t = mysqli_fetch_assoc($result)) {
        [$label, $tipe] = status_pinjaman($t["status_transaksi"], $t["tanggal_jatuh_tempo"]);
        $denda_live = hitung_denda_live($t["tanggal_jatuh_tempo"]);
    ?>
    <div class="row-item">
        <div class="row-text">
            <p class="row-title"><?= htmlspecialchars($t["judul_buku"]) ?></p>
            <p class="row-sub"><?= htmlspecialchars($t["nama_anggota"]) ?> &middot; Jatuh tempo <?= $t["tanggal_jatuh_tempo"] ?></p>
        </div>
        <div class="row-actions">
            <?php if ($denda_live > 0) { ?>
                <span class="badge badge-danger">Denda <?= rupiah($denda_live) ?></span>
            <?php } ?>
            <span class="badge badge-<?= $tipe ?>"><?= $label ?></span>
            <form method="POST" action="konfirmasi.php" style="margin:0;"
                  onsubmit="return confirm('Apakah Anda ingin mengonfirmasi pengembalian buku ini?')">
                <input type="hidden" name="id_transaksi" value="<?= $t['id_transaksi'] ?>">
                <button type="submit" class="btn btn-primary btn-sm">Konfirmasi kembali</button>
            </form>
        </div>
    </div>
    <?php } ?>
</div>
<?php require "../layout/footer.php"; ?>
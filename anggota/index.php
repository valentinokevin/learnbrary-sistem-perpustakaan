<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
$current = "anggota";

$cari = isset($_GET["cari"]) ? mysqli_real_escape_string($koneksi, $_GET["cari"]) : "";
$result = mysqli_query($koneksi, "SELECT * FROM anggota WHERE nama_anggota LIKE '%$cari%' ORDER BY nama_anggota");
require "../layout/header.php";
?>
<h1 class="page-title">Data anggota</h1>
<p class="page-subtitle">Kelola data anggota perpustakaan.</p>

<?php if (isset($_GET["status"])) { ?><div class="alert alert-success">Data berhasil disimpan.</div><?php } ?>

<div class="card">
    <form method="GET" class="search-bar">
        <input type="text" name="cari" placeholder="Cari nama anggota..." value="<?= htmlspecialchars($cari) ?>">
        <button class="btn btn-outline" type="submit">Cari</button>
        <a href="tambah.php" class="btn btn-primary" style="margin-left:auto;">+ Tambah anggota</a>
    </form>

    <table class="table-simple">
        <tr><th>Nama</th><th>Email</th><th>No. telepon</th><th></th></tr>
        <?php while ($a = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= htmlspecialchars($a["nama_anggota"]) ?></td>
            <td><?= htmlspecialchars($a["email"]) ?></td>
            <td><?= htmlspecialchars($a["no_telepon"]) ?></td>
            <td>
                <a href="edit.php?id=<?= $a['id_anggota'] ?>" class="btn btn-outline btn-sm">Edit</a>
                <a href="hapus.php?id=<?= $a['id_anggota'] ?>" class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php require "../layout/footer.php"; ?>
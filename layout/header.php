<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learnbrary</title>
    <link rel="stylesheet" href="<?= $base_path ?>/assets/css/style.css">
</head>
<body>

<div class="topbar-mobile">
    <div>
        <p class="brand">Learnbrary</p>
        <p class="topbar-name"><?= htmlspecialchars($_SESSION["nama"]) ?></p>
    </div>
    <button class="hamburger-btn" id="btnMenu" aria-label="Buka menu">&#9776;</button>
</div>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
    <aside class="sidebar" id="sidebarMenu">
        <p class="brand">Learnbrary</p>
        <p class="role"><?= htmlspecialchars(ucfirst($_SESSION["role"])) ?> &middot; <?= htmlspecialchars($_SESSION["nama"]) ?></p>

        <?php if ($_SESSION["role"] == "admin") { ?>
            <a href="<?= $base_path ?>/dashboard.php" class="nav-item <?= $current=="dashboard"?"active":"" ?>">Dashboard</a>
            <a href="<?= $base_path ?>/buku/index.php" class="nav-item <?= $current=="buku"?"active":"" ?>">Data buku</a>
            <a href="<?= $base_path ?>/anggota/index.php" class="nav-item <?= $current=="anggota"?"active":"" ?>">Data anggota</a>
            <a href="<?= $base_path ?>/peminjaman/index.php" class="nav-item <?= $current=="peminjaman"?"active":"" ?>">Peminjaman</a>
            <a href="<?= $base_path ?>/pengembalian/index.php" class="nav-item <?= $current=="pengembalian"?"active":"" ?>">Pengembalian</a>
            <a href="<?= $base_path ?>/laporan/index.php" class="nav-item <?= $current=="laporan"?"active":"" ?>">Laporan</a>
        <?php } else { ?>
            <a href="<?= $base_path ?>/dashboard.php" class="nav-item <?= $current=="dashboard"?"active":"" ?>">Dashboard</a>
            <a href="<?= $base_path ?>/katalog/index.php" class="nav-item <?= $current=="katalog"?"active":"" ?>">Katalog buku</a>
            <a href="<?= $base_path ?>/peminjaman/riwayat.php" class="nav-item <?= $current=="riwayat"?"active":"" ?>">Histori &amp; denda</a>
        <?php } ?>

        <a href="<?= $base_path ?>/logout.php" class="nav-item" style="margin-top:16px;"
           onclick="return confirm('Apakah Anda ingin logout?')">Logout</a>
    </aside>
    <main class="main-content">
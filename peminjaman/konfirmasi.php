<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
 
$id_transaksi = mysqli_real_escape_string($koneksi, $_GET["id"]);
$aksi         = $_GET["aksi"]; // 'setuju' atau 'tolak'
$id_admin     = $_SESSION["id"];
 
if ($aksi == "setuju") {
    mysqli_query($koneksi, "UPDATE transaksi_peminjaman
        SET status_transaksi = 'Dipinjam', id_admin = '$id_admin'
        WHERE id_transaksi = '$id_transaksi'");
 
    $cek  = mysqli_query($koneksi, "SELECT id_buku FROM transaksi_peminjaman WHERE id_transaksi = '$id_transaksi'");
    $data = mysqli_fetch_assoc($cek);
    mysqli_query($koneksi, "UPDATE buku SET stok = stok - 1 WHERE id_buku = '{$data['id_buku']}'");
} else {
    mysqli_query($koneksi, "UPDATE transaksi_peminjaman
        SET status_transaksi = 'Ditolak', id_admin = '$id_admin'
        WHERE id_transaksi = '$id_transaksi'");
}
 
header("Location: index.php?status=diproses");
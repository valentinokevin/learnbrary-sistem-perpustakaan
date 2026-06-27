<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }
 
$id_transaksi = mysqli_real_escape_string($koneksi, $_POST["id_transaksi"]);
$tgl_kembali  = date("Y-m-d");
 
$cek        = mysqli_query($koneksi, "SELECT * FROM transaksi_peminjaman WHERE id_transaksi = '$id_transaksi'");
$transaksi  = mysqli_fetch_assoc($cek);
 
$selisih_hari = (strtotime($tgl_kembali) - strtotime($transaksi["tanggal_jatuh_tempo"])) / 86400;
$denda        = $selisih_hari > 0 ? $selisih_hari * 2000 : 0;
 
mysqli_query($koneksi, "UPDATE transaksi_peminjaman
    SET tanggal_kembali = '$tgl_kembali', denda = $denda, status_transaksi = 'Selesai'
    WHERE id_transaksi = '$id_transaksi'");
 
mysqli_query($koneksi, "UPDATE buku SET stok = stok + 1 WHERE id_buku = '{$transaksi['id_buku']}'");
 
header("Location: index.php?status=selesai&denda=$denda");
exit;
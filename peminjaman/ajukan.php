<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "anggota") { header("Location: ../login.php"); exit; }

$id_buku    = mysqli_real_escape_string($koneksi, $_POST["id_buku"]);
$id_anggota = $_SESSION["id"];

$cek  = mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku = '$id_buku'");
$buku = mysqli_fetch_assoc($cek);

if ($buku && $buku["stok"] > 0) {
    $cek_id = mysqli_query($koneksi, "SELECT id_transaksi FROM transaksi_peminjaman ORDER BY id_transaksi DESC LIMIT 1");
    if ($row = mysqli_fetch_assoc($cek_id)) {
        $nomor = (int) substr($row["id_transaksi"], 2) + 1;
    } else {
        $nomor = 1;
    }
    $id_transaksi = "TR" . str_pad($nomor, 3, "0", STR_PAD_LEFT);

    $tgl_pinjam  = date("Y-m-d");
    $jatuh_tempo = date("Y-m-d", strtotime("+7 days"));

    mysqli_query($koneksi, "INSERT INTO transaksi_peminjaman
        (id_transaksi, id_anggota, id_buku, tanggal_pinjam, tanggal_jatuh_tempo)
        VALUES ('$id_transaksi', '$id_anggota', '$id_buku', '$tgl_pinjam', '$jatuh_tempo')");

    header("Location: ../katalog/index.php?msg=diajukan");
} else {
    header("Location: ../katalog/index.php?msg=stok_kosong");
}
exit;
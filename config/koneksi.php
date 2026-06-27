<?php
$base_path = "/perpus-app";

$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "db_perpustakaan";
 
$koneksi = mysqli_connect($host, $user, $pass, $dbname);
 
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function rupiah($angka) {
    return "Rp" . number_format($angka, 0, ',', '.');
}

function status_pinjaman($status, $jatuh_tempo) {
    if ($status == "Menunggu Konfirmasi") return ["Menunggu konfirmasi", "warning"];
    if ($status == "Ditolak")             return ["Ditolak", "danger"];
    if ($status == "Selesai")             return ["Selesai", "success"];

    $sekarang    = time();
    $tempo       = strtotime($jatuh_tempo . " 23:59:59"); // batas akhir hari jatuh tempo
    $selisih_jam = ($tempo - $sekarang) / 3600;

    if ($selisih_jam < 0) {
        $jam_telat = abs($selisih_jam);
        if ($jam_telat < 24) {
            $jam = max(1, (int) ceil($jam_telat));
            return ["Terlambat $jam jam", "danger"];
        }
        $hari_telat = (int) floor($jam_telat / 24);
        return ["Terlambat $hari_telat hari", "danger"];
    }

    if ($selisih_jam < 24) {
        $jam = max(1, (int) ceil($selisih_jam));
        return ["Sisa $jam jam", "info"];
    }

    $hari = (int) floor($selisih_jam / 24);
    return ["Sisa $hari hari", "info"];
}

function hitung_denda_live($jatuh_tempo) {
    $selisih_hari = (strtotime(date("Y-m-d")) - strtotime($jatuh_tempo)) / 86400;
    return $selisih_hari > 0 ? $selisih_hari * 2000 : 0;
}
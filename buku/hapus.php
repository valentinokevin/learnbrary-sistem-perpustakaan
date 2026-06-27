<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }

$id_buku = mysqli_real_escape_string($koneksi, $_GET["id"]);
mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id_buku'");
header("Location: index.php?status=sukses");
exit;
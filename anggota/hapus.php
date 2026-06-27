<?php
session_start();
require "../config/koneksi.php";
if ($_SESSION["role"] !== "admin") { header("Location: ../login.php"); exit; }

$id = mysqli_real_escape_string($koneksi, $_GET["id"]);
mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");
header("Location: index.php?status=sukses");
exit;
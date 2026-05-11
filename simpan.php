<?php
include 'koneksi.php';

$tanggal = $_POST['tanggal'];
$keterangan = $_POST['keterangan'];
$jenis = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

mysqli_query($conn, "
INSERT INTO transaksi(tanggal,keterangan,jenis,jumlah)
VALUES('$tanggal','$keterangan','$jenis','$jumlah')
");

header('Location:index.php');
?>

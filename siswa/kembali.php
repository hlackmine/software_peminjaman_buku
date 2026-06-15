<?php
include "header_siswa.php";

$id_transaksi = $_GET['id'];
$id_buku = $_GET['buku'];

mysqli_query($koneksi, "UPDATE transaksi SET status='kembalikan'
WHERE id_transaksi='$id_transaksi'");

mysqli_query($koneksi, "UPDATE buku SET status='Y'
WHERE id_buku='$id_buku'");

echo "<script>
alert('Buku berhasil dikembalikan');
location='pinjam.php';</script>";
?>
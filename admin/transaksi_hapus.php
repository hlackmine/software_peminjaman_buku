<?php 
include "../config/session_admin.php";
include "../config/koneksi.php";

mysqli_query($koneksi,"DELETE FROM transaksi WHERE id_transaksi=$_GET[id]");

mysqli_query($koneksi,
"UPDATE buku SET status='Y' WHERE id_buku=$_GET[buku]");

header("location:transaksi.php");

?>
<?php 
include "../config/session_admin.php";
include "../config/koneksi.php";

mysqli_query($koneksi,"DELETE FROM buku WHERE id_buku=$_GET[id]");
header("location:buku.php");

?>
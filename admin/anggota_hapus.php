<?php 
include "../config/session_admin.php";
include "../config/koneksi.php";

mysqli_query($koneksi,"DELETE FROM anggota WHERE id_anggota=$_GET[id]");
header("location:anggota.php");

?>
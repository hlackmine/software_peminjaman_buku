<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
?>
<?php 
include "../config/session_siswa.php";
include "../config/koneksi.php";
?>
<link rel="stylesheet" href="../style.css">

<div class="header">
    <h1>Website Perpustakaan Al-Muntaha</h1>
    <div class="nav">
        <a href="dasboard.php">Dasboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="pinjam.php">Manajemen Buku</a>
        <a href="../auth/loguot.php" onclick="return confirm('Apakah anda ingin Log out ?')">Log Out</a>
    </div>
</div>



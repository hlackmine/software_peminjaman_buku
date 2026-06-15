<?php 
include "../config/session_admin.php";
include "../config/koneksi.php";
?>
<link rel="stylesheet" href="../style.css">

<div class="header">
    <h1>Website Perpustakaan Al-Muntaha</h1>
    <div class="nav">
        <a href="dasboard.php">Dasboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="transaksi.php">Transaksi</a>
        <a href="anggota.php">Anggota</a>
        <a href="../auth/loguot.php" onclick="return confirm('Apakah anda ingin Log out ?')">Log Out</a>
    </div>
</div>



<?php include "header.php"; ?>

<a class="btn btn-kembali" href="buku.php">Kembali</a>

<h2>Tambah Buku</h2>
<form method="post">
    <input type="text" name="judul" placeholder="Judul Buku">
    <input type="text" name="pengarang" placeholder="pengarang">
    <input type="text" name="penerbit" placeholder="penerbit">
    <button name="simpan">Simpan</button>
</form>
<?php
if (isset($_POST['simpan'])){
    mysqli_query($koneksi,"INSERT INTO buku VALUES
     (NULL,'$_POST[judul]','$_POST[pengarang]','$_POST[penerbit]','Y')");
    header("location:buku.php");
}

include "footer.php";
?>
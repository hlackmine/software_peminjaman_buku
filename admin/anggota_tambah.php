<?php include "header.php"; ?>

<a class="btn btn-kembali" href="buku.php">Kembali</a>

<h2>Tambah Anggota Baru</h2>
<form method="post">
    <input type="text" name="nama" placeholder="Nama Anggota" required>
    <input type="text" name="username" placeholder="username" required>
    <input type="password" name="password" placeholder="password" required>
    <select name="level">
        <option value="user">Siswa</option>
        <option value="admin">Admin</option>
</select>
    <button name="simpan">Simpan</button>
</form>
<?php
if (isset($_POST['simpan'])){
    mysqli_query($koneksi,"INSERT INTO anggota VALUES
     (NULL,'$_POST[nama]','$_POST[username]','$_POST[passowrd]','$_POST[level]')");
    header("location:anggota.php");
}

include "footer.php";
?>
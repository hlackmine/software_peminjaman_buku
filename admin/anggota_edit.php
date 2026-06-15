<?php 
include "header.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM anggota WHERE id_anggota=$_GET[id]")
);
?>

<a class="btn btn-kembali" href="anggota.php">Kembali</a>
<h2>Edit Anggota</h2>
<form method="post">
<input type="text" name="nama"  placeholder="Nama" value="<?= $data['nama_anggota'] ?>">
<input type="text" name="username" placeholder="username"value="<?= $data['username'] ?>">
<input type="text" name="password" placeholder="password"value="<?= $data['password'] ?>">

<select name="level">
    <option value="user" <?= $data['level']=='user'?'selected':''?>>Siswa</option>
    <option value="admin" <?= $data['level']=='admin'?'selected':''?>>Admin</option>
</select>
<button name="update">Update</button>
</form>

<?php 
if (isset($_POST['update'])){
    mysqli_query($koneksi, 
    "UPDATE anggota SET
    nama_anggota='$_POST[nama]',
    username='$_POST[username]',
    password='$_POST[password]',
    level='$_POST[level]'
    WHERE id_anggota=$_GET[id]");
    header("location:anggota.php");
    
}
include "footer.php";
?>
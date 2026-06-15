<?php include "header.php"; ?>
<form method="post">
    <input type="text" name="nama_anggota" 
    placeholder="Nama Anggota" required>
    <input type="text" name="username"
     placeholder="username" required>
    <input type="password" name="password" 
    placeholder="password" required>
    <select name="level">
        <option value="user">Siswa</option>
          <option value="admin">Admin</option>
</select>
    <button name="simpan">Simpan</button>
</form>
<?php
if (isset($_POST['simpan'])){
    $nama = $_POST['nama_anggota'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = $_POST['level'];
    $query = "INSERT INTO anggota(nama_anggota,username,password,level) VALUES ('$nama','$username','$password','$level')";

    if (mysqli_query($koneksi,$query)) {
        header("location: index.php");
    } else{
        echo mysqli_error($koneksi);
    }

}


?>
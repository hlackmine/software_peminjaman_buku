<?php  
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];
 $query = mysqli_query($koneksi,
  "SELECT * FROM anggota
   WHERE username='$username'
   AND password='$password'");

 $data = mysqli_fetch_assoc($query);

 if ($data){
 $_SESSION['id_anggota'] = $data['id_anggota'];
 $_SESSION['level'] = $data['level'];

 if ($data['level'] == "admin"){
    header("location:../admin/dasboard.php");
 }else {
    header("location:../siswa/dasboard.php");
 } 
}else {
    echo "Login Gagal!";
 }
?>
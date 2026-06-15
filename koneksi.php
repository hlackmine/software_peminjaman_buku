<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ukk_web_rizalaji";

$koneksi = mysqli_connect($host,$user,$pass,$db);

if (!$koneksi){
    die("konkesi gagal: " .mysqli_connect_error());
}
?>
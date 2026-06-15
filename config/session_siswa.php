<?php  
session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] != 'user') {
    header("location../index.php");
    exit;
}
?>
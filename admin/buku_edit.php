<?php 
include "header.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM buku WHERE id_buku=$_GET[id]")
);
?>

<a class="btn btn-kembali" href="buku.php">Kembali</a>
<h2>Edit Buku</h2>
<form method="post">
<input type="text" name="judul" value="<?= $data['judul_buku'] ?>">
<input type="text" name="pengarang" value="<?= $data['pengarang'] ?>">
<input type="text" name="penerbit" value="<?= $data['penerbit'] ?>">
<button name="update">Update</button>
</form>

<?php 
if (isset($_POST['update'])){
    mysqli_query($koneksi, 
    "UPDATE buku SET
    judul_buku='$_POST[judul]',
    pengarang='$_POST[pengarang]',
    penerbit='$_POST[penerbit]' WHERE id_buku=$_GET[id]");
    header("location:buku.php");
    
}
include "footer.php";
?>
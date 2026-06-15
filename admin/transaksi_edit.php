<?php include "header.php";

$data = mysqli_fetch_assoc(
    mysqli_query($koneksi,"SELECT * FROM transaksi WHERE id_transaksi = $_GET[id]"));
    $buku = mysqli_query($koneksi,"SELECT *FROM buku");



$anggota = mysqli_query($koneksi,"SELECT * FROM anggota WHERE level='user'");
$buku = mysqli_query($koneksi,"SELECT * FROM buku");
?>

<a class="btn btn-kembali" href="transaksi.php">Kembali</a>
<h2>Edit transaksi peminjaman buku</h2>

<form method="post">
    <select name="id_anggota">
        <?php while($a=mysqli_fetch_assoc($anggota)){?>
            <option value="<?= $a['id_anggota'] ?>">
                <?= $a['id_anggota']==$data['id_anggota']?'selected':'' ?>
                <?=$a['nama_anggota'] ?>
        </option>
        <?php } ?>
        </select>

        <select name="id_buku">
        <?php while($b=mysqli_fetch_assoc($buku)){?>
            <option value="<?= $b['id_buku'] ?>">
                <?=$b['judul_buku'] ?>
        </option>
        <?php } ?>
        </select>

        <select name="status">
            <option value="pinjam" <?= $data['status']=='pinjam'?'selected':'' ?>>Pinjam</option>
            <option value="kembalikan" <?= $data['status']=='kembalikan'?'selected':'' ?>>Kembalikan</option>
        </select>

        <button name="update">Simpan</button>
        </form>

<?php
if (isset($_POST['update'])){
    mysqli_query($koneksi,
    "UPDATE transaksi SET
     id_anggota='$_POST[id_anggota]',
     id_buku='$_POST[id_buku]',
     status='$_POST[status]'
     WHERE id_transaksi=$_GET[id]");

     if($_POST['status']=="kembalikan"){
        mysqli_query($koneksi,
        "UPDATE buku SET status='Y' 
        WHERE id_buku='$_POST[id_buku]'");

     }
    header("location:transaksi.php");
}

include "footer.php";
?>
        



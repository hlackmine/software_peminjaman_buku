<?php include "header.php";

$anggota = mysqli_query($koneksi,"SELECT * FROM anggota WHERE level='user'");
$buku = mysqli_query($koneksi,"SELECT * FROM buku WHERE status='Y'");
?>

<a class="btn btn-kembali" href="transaksi.php">Kembali</a>
<h2>Tambah transaksi peminjaman buku</h2>

<form method="post">
    <select name="id_anggota">
        <?php while($a=mysqli_fetch_assoc($anggota)){?>
            <option value="<?= $a['id_anggota'] ?>">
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
            <option value="pinjam">Pinjam</option>
            <option value="kembalikan">Kembali</option>
        </select>

        <button name="simpan">Simpan</button>
        </form>

<?php
if (isset($_POST['simpan'])){
    mysqli_query($koneksi,
    "INSERT INTO transaksi VALUES
     (NULL,'$_POST[id_anggota]','$_POST[id_buku]','$_POST[status]')");

     if($_POST['status']=="pinjam"){
        mysqli_query($koneksi,
        "UPDATE buku SET status='N' WHERE id_buku='$_POST[id_buku]'");

     }
    header("location:transaksi.php");
}

include "footer.php";
?>
        



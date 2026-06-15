<?php
include "header_siswa.php";

$buku = mysqli_query($koneksi,"SELECT *FROM buku WHERE status='Y'");

$pinjam = mysqli_query($koneksi,"SELECT
 transaksi.id_transaksi, transaksi.id_buku, buku.judul_buku
 FROM transaksi JOIN buku ON transaksi.id_buku = buku.id_buku
 WHERE transaksi.id_anggota = '$_SESSION[id_anggota]'
 AND transaksi.status = 'pinjam'
 ");
?>

<h3>peminjaman buku</h3>
<form method="post">
    <label>pilihan Buku yang akan Anda pinjam</label>
    <select name="id_buku" required>
        <option value="">Pilih Buku</option>
        <?php
while($b= mysqli_fetch_assoc($buku)) :
        ?>
        <option value="<?= $b['id_buku']; ?>">
            <?= $b['judul_buku']; ?>
</option>
<?php endwhile; ?>
</select>
<button type="submit" name="pinjam">Pinjam</button>
</form>

<hr>

<h3>Buku yang sedang di pinjam</h3>
<table>
    <tr>
        <th>NO</th>
        <th>Judul Buku</th>
        <th>Status</th>
        <th>Aksi</th>
</tr>

<?php
$no = 1;
if (mysqli_num_rows($pinjam) > 0) :
    while ($p = mysqli_fetch_assoc($pinjam)) :
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $p['judul_buku']; ?></td>
    <td>Dipinjam</td>
    <td>
        <a class="btn btn-hapus"
        href="kembali.php?id=<?= $p['id_transaksi']; ?>&buku=<?= $p['id_buku']; ?>"
        onclick="return confirm('Ingin Kembalikan Buku Ini?')">
        Kembalikan Buku
</a>
</td>
</tr>
<?php endwhile; else : ?>
    <tr>
        <td colspan="4" align="center">Belum ada buku yang di pinjam</td>
</tr>
<?php endif; ?>
</table>

<?php
if(isset($_POST['pinjam'])){
    mysqli_query($koneksi, "INSERT INTO transaksi
    (id_anggota,id_buku, status) VALUES(
    '$_SESSION[id_anggota]',
    '$_POST[id_buku]',
    'pinjam')");

mysqli_query($koneksi, "UPDATE buku SET status='N'
WHERE id_buku='$_POST[id_buku]'");

echo "<script> location='pinjam.php';</script>";
}
include "footer_siswa.php";
?>

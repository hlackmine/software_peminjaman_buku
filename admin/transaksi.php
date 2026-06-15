<?php include "header.php" ?>

<div class="container">
    <h2>Data Transaksi</h2>
    <?php
    $data = mysqli_query($koneksi,"SELECT * FROM transaksi");
    $total_transaksi = mysqli_num_rows($data);
    ?>
    <p>Total transaksi: <?php echo $total_transaksi; ?></p>
    <input type="text" id="cari" placeholder="Cari transaksi..." style="padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 3px;" onkeyup="filterTransaksi()">
    <a href="transaksi_tambah.php" class="btn btn-tambah">Tambah Transaksi</a>

    <table id="tableTransaksi">
        <tr>
            <th>NO</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no=1;
        $data = mysqli_query($koneksi,
        "SELECT transaksi.*, anggota.nama_anggota, buku.judul_buku
        FROM transaksi
        JOIN anggota ON transaksi.id_anggota=anggota.id_anggota
        JOIN buku ON transaksi.id_buku=buku.id_buku");
        while( $d=mysqli_fetch_assoc($data)){
        ?>
        <tr class="transaksirow">
            <td><?= $no++ ?></td>
            <td class="namaanggota"><?= $d['nama_anggota']?></td>
            <td class="judulbuku"><?=$d['judul_buku']?></td>
            <td><?=$d['status']?></td>
            <td>
                <a class="btn btn-edit" href="transaksi_edit.php?id=<?= $d['id_transaksi'] ?>">Edit</a>
                <a class="btn btn-hapus" href="transaksi_hapus.php?id=<?= $d['id_transaksi'] ?>&buku=<?= $d['id_buku'] ?>" onclick="return confirm('Hapus Transaksi')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<script>
function filterTransaksi() {
    var input = document.getElementById('cari').value.toLowerCase();
    var rows = document.querySelectorAll('#tableTransaksi .transaksirow');
    
    rows.forEach(function(row) {
        var nama = row.querySelector('.namaanggota').textContent.toLowerCase();
        var buku = row.querySelector('.judulbuku').textContent.toLowerCase();
        
        if (nama.includes(input) || buku.includes(input)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?php include "footer.php"; ?>
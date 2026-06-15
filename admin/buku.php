<?php include "header.php" ?>

<div class="container">
    <h2>Data Buku</h2>
     <h4> Y = Tersedia | N = Terpinjam</h4>
    <?php
    $data = mysqli_query($koneksi,"SELECT * FROM buku");
    $total_buku = mysqli_num_rows($data);
    ?>
    <p>Total Buku: <?php echo $total_buku; ?></p>
    <input type="text" id="cari" placeholder="Cari buku..." style="padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 3px;" onkeyup="filterBooks()">
    <a href="buku_tambah.php" class="btn btn-tambah">Tambah Buku</a>

    <table id="bookTable">
        <tr>
            <th>NO</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no=1;
        $query = "SELECT * FROM buku";
        $data = mysqli_query($koneksi, $query);
        while( $d=mysqli_fetch_assoc($data)){
        ?>
        <tr class="bookRow">
            <td><?= $no++ ?></td>
            <td class="judul"><?= $d['judul_buku']?></td>
            <td class="pengarang"><?=$d['pengarang']?></td>
            <td class="penerbit"><?=$d['penerbit']?></td>
            <td><?=$d['status']?></td>
            <td>
                <a class="btn btn-edit" href="buku_edit.php?id=<?= $d['id_buku'] ?>">Edit</a>
                <a class="btn btn-hapus" href="buku_hapus.php?id=<?= $d['id_buku'] ?>" onclick="return confirm('Hapus Data')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<script>
function filterBooks() {
    var input = document.getElementById('cari').value.toLowerCase();
    var rows = document.querySelectorAll('#bookTable .bookRow');
    
    rows.forEach(function(row) {
        var judul = row.querySelector('.judul').textContent.toLowerCase();
        var pengarang = row.querySelector('.pengarang').textContent.toLowerCase();
        var penerbit = row.querySelector('.penerbit').textContent.toLowerCase();
        
        if (judul.includes(input) || pengarang.includes(input) || penerbit.includes(input)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
        
    });
}
</script>

<?php include "footer.php"; ?>
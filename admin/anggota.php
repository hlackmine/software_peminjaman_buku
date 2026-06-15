<?php include "header.php" ?>

<div class="container">
    <h2>Data Anggota</h2>
    <?php
    $data = mysqli_query($koneksi,"SELECT * FROM anggota");
    $total_anggota = mysqli_num_rows($data);
    ?>
    <p>Total Anggota: <?php echo $total_anggota; ?></p>
    <input type="text" id="cari" placeholder="Cari anggota..." style="padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 3px;" onkeyup="filteranggota()">
    <a href="anggota_tambah.php" class="btn btn-tambah">Tambah Anggota</a>

    <table id="anggotaTable">
        <tr>
            <th>NO</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Password</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no=1;
        while( $d=mysqli_fetch_assoc($data)){
        ?>
        <tr class="anggotaRow">
            <td><?= $no++ ?></td>
            <td class="nama"><b><i><?= $d['nama_anggota']?></i></b></td>
            <td class="username"><b><i><?=$d['username']?></i></b></td>
            <td><b><i><?=$d['password']?></i></b></td>
            <td><b><i><?=$d['level']?></i></b></td>
            <td>
                <a class="btn btn-edit" href="anggota_edit.php?id=<?= $d['id_anggota'] ?>">Edit</a>
                <a class="btn btn-hapus" href="anggota_hapus.php?id=<?= $d['id_anggota'] ?>" onclick="return confirm('Hapus anggota?')">Hapus</a>

            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<script>
function filteranggota() {
    var input = document.getElementById('cari').value.toLowerCase();
    var rows = document.querySelectorAll('#anggotaTable .anggotaRow');
    
    rows.forEach(function(row) {
        var nama = row.querySelector('.nama').textContent.toLowerCase();
        var username = row.querySelector('.username').textContent.toLowerCase();
            
        if (nama.includes(input) || username.includes(input)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>

<?php include "footer.php"; ?>
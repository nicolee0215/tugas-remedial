<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Guru</title>
</head>
<body>

<h2>Data Guru</h2>

<a href="tambah.php">Tambah Guru</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>NIP</th>
        <th>Nama Guru</th>
        <th>Mata Pelajaran</th>
        <th>Guru Pengajar</th>
        <th>Aksi</th>
    </tr>

    <?php
    $data = mysqli_query($koneksi, "SELECT * FROM guru");

    while($d = mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $d['id']; ?></td>
        <td><?php echo $d['nip']; ?></td>
        <td><?php echo $d['nama_guru']; ?></td>
        <td><?php echo $d['mata_pelajaran']; ?></td>
        <td><?php echo $d['guru_pengajar']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM guru WHERE id='$id'");

$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    mysqli_query($koneksi,
    "UPDATE guru SET
    nip='$_POST[nip]',
    nama_guru='$_POST[nama_guru]',
    mata_pelajaran='$_POST[mata_pelajaran]',
    guru_pengajar='$_POST[guru_pengajar]'
    WHERE id='$id'");

    header("Location:index.php");
}
?>

<h2>Edit Guru</h2>

<form method="POST">
    NIP:<br>
    <input type="text" name="nip" value="<?php echo $d['nip']; ?>"><br><br>

    Nama Guru:<br>
    <input type="text" name="nama_guru" value="<?php echo $d['nama_guru']; ?>"><br><br>

    Mata Pelajaran:<br>
    <input type="text" name="mata_pelajaran" value="<?php echo $d['mata_pelajaran']; ?>"><br><br>

    Guru Pengajar:<br>
    <input type="text" name="guru_pengajar" value="<?php echo $d['guru_pengajar']; ?>"><br><br>

    <button type="submit" name="update">Update</button>
</form>
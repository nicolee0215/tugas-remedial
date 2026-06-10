<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){
    mysqli_query($koneksi,
    "INSERT INTO guru VALUES(
    '',
    '$_POST[nip]',
    '$_POST[nama_guru]',
    '$_POST[mata_pelajaran]',
    '$_POST[guru_pengajar]'
    )");

    header("Location:index.php");
}
?>

<h2>Tambah Guru</h2>

<form method="POST">
    NIP:<br>
    <input type="text" name="nip"><br><br>

    Nama Guru:<br>
    <input type="text" name="nama_guru"><br><br>

    Mata Pelajaran:<br>
    <input type="text" name="mata_pelajaran"><br><br>

    Guru Pengajar:<br>
    <input type="text" name="guru_pengajar"><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
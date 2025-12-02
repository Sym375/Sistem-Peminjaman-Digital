<?php
include "koneksi.php";

mysqli_query($koneksi, "
UPDATE peminjaman SET 
    nomor='$_POST[nomor]',
    hari='$_POST[hari]',
    tanggal='$_POST[tanggal]',
    nama_peminjam='$_POST[nama_peminjam]',
    nim='$_POST[nim]',
    kelas='$_POST[kelas]',
    nama_alat='$_POST[nama_alat]',
    jumlah='$_POST[jumlah]',
    mata_kuliah='$_POST[mata_kuliah]',
    pengampu='$_POST[pengampu]',
    jam_pinjam='$_POST[jam_pinjam]'
WHERE id='$_POST[id]'
");

header("location:index.php");
?>

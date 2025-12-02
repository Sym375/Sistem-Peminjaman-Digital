<?php
include "koneksi.php";
$id = $_GET['id'];

mysqli_query($koneksi, "
UPDATE peminjaman SET 
    jam_kembali = CURTIME()
WHERE id = $id
");

header("location:index.php");
?>

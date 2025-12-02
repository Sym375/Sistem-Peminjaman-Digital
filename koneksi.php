<?php
$koneksi = mysqli_connect("localhost", "root", "", "sistem_peminjaman");

if(!$koneksi){
    echo "Koneksi gagal : " . mysqli_connect_error();
}
?>

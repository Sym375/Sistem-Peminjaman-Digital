<?php
include "koneksi.php";

// Ambil nomor terakhir
$q = mysqli_query($koneksi, "SELECT MAX(nomor) AS nomor_terakhir FROM peminjaman");
$data = mysqli_fetch_array($q);
$nomor_baru = $data['nomor_terakhir'] + 1;

// Tanggal dari form
$tanggal = $_POST['tanggal'];

// Tentukan hari otomatis
$hariInggris = date('l', strtotime($tanggal));

$hari = [
    'Monday'    => 'Senin',
    'Tuesday'   => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday'  => 'Kamis',
    'Friday'    => 'Jumat',
    'Saturday'  => 'Sabtu',
    'Sunday'    => 'Minggu',
][$hariInggris];

// Simpan data ke database
mysqli_query($koneksi, "INSERT INTO peminjaman VALUES (
    NULL,
    '$nomor_baru',
    '$tanggal',
    '$hari',
    '$_POST[nama_peminjam]',
    '$_POST[nim]',
    '$_POST[kelas]',
    '$_POST[nama_alat]',
    '$_POST[jumlah]',
    '$_POST[mata_kuliah]',
    '$_POST[pengampu]',
    '$_POST[jam_pinjam]',
    NULL
)");

header("location:index.php");
?>

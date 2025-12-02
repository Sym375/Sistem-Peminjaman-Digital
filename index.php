<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Alat</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Data Peminjaman Alat</h1>
        <div class="controls">
            <a href="tambah.php" class="btn btn-success w-100">Tambah Data</a>
        </div>
    </div>

    <div class="card table-wrap">

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Hari/Tanggal</th>
                    <th>Nama Peminjam</th>
                    <th>NIM</th>
                    <th>Kelas</th>
                    <th>Nama Alat/Kode</th>
                    <th>Jumlah</th>
                    <th>Mata Kuliah</th>
                    <th>Pengampu</th>
                    <th>Jam Pinjam</th>
                    <th>Jam Kembali</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            include "koneksi.php";
            $data = mysqli_query($koneksi, "SELECT * FROM peminjaman");
            $no = 1;
            while($d = mysqli_fetch_array($data)){
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['hari'] . " / " . $d['tanggal']; ?></td>
                    <td><?= $d['nama_peminjam']; ?></td>
                    <td><?= $d['nim']; ?></td>
                    <td><?= $d['kelas']; ?></td>
                    <td><?= $d['nama_alat']; ?></td>
                    <td><?= $d['jumlah']; ?></td>
                    <td><?= $d['mata_kuliah']; ?></td>
                    <td><?= $d['pengampu']; ?></td>
                    <td><?= $d['jam_pinjam']; ?></td>
                    <td><?= $d['jam_kembali']; ?></td>

                    <td class="actions">
                        <a class="link edit" href="edit.php?id=<?= $d['id']; ?>">Edit</a>
                        <a class="link del" href="hapus.php?id=<?= $d['id']; ?>" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                        <a class="link return" href="kembalikan.php?id=<?= $d['id']; ?>">Kembalikan</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>
    </div>
</div>

</body>
</html>

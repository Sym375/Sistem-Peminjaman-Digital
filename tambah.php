<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Peminjaman</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Tambah Data Peminjaman</h1>
        
    </div>

    <div class="card">

        <form method="POST" action="tambah_proses.php">

            <div class="form-grid">

                <div class="form-row">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required>
                </div>

                <div class="form-row">
                    <label>Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" required>
                </div>

                <div class="form-row">
                    <label>NIM</label>
                    <input type="text" name="nim" required>
                </div>

                <div class="form-row">
                    <label>Kelas</label>
                    <input type="text" name="kelas" required>
                </div>

                <div class="form-row">
                    <label>Nama Alat</label>
                    <input type="text" name="nama_alat" required>
                </div>

                <div class="form-row">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" required>
                </div>

                <div class="form-row">
                    <label>Mata Kuliah</label>
                    <input type="text" name="mata_kuliah" required>
                </div>

                <div class="form-row">
                    <label>Pengampu</label>
                    <input type="text" name="pengampu" required>
                </div>

                <div class="form-row">
                    <label>Jam Peminjaman</label>
                    <input type="time" name="jam_pinjam" required>
                </div>

            </div>
            
            <div class="row mt-4">
    <div class="col-md-6">
        <button class="btn btn-success w-100 my-2">Simpan</button>
    </div>

    <div class="col-md-6">
        <a href="index.php" class="btn btn-secondary w-100 my-2">Kembali</a>
    </div>
</div>


            

        </form>

    </div>
</div>

</body>
</html>

<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow w-50 mx-auto">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Data Siswa</h4>
        </div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" required>
                </div>

                <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                <a href="tampil.php" class="btn btn-secondary">Kembali</a>
            </form>

            <?php
            if (isset($_POST['simpan'])) {
                $query = $pdo->prepare("INSERT INTO siswa (nama, kelas, jurusan) VALUES (?, ?, ?)");
                $query->execute([$_POST['nama'], $_POST['kelas'], $_POST['jurusan']]);

                echo "<div class='alert alert-success mt-3'>Data berhasil disimpan!</div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>

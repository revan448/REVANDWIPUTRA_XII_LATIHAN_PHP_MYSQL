<?php
include 'koneksi.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow w-50 mx-auto">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Data Siswa</h4>
        </div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" value="<?= $data['nama'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" value="<?= $data['kelas'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" value="<?= $data['jurusan'] ?>" class="form-control" required>
                </div>

                <button type="submit" name="update" class="btn btn-warning">Update</button>
                <a href="tampil.php" class="btn btn-secondary">Kembali</a>
            </form>

            <?php
            if (isset($_POST['update'])) {
                $up = $pdo->prepare("UPDATE siswa SET nama=?, kelas=?, jurusan=? WHERE id=?");
                $up->execute([
                    $_POST['nama'],
                    $_POST['kelas'],
                    $_POST['jurusan'],
                    $id
                ]);

                echo "<div class='alert alert-success mt-3'>Data berhasil diupdate!</div>";
            }
            ?>
        </div>
    </div>
</div>

</body>
</html>

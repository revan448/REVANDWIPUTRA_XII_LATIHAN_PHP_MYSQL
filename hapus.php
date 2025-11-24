<?php
include 'koneksi.php';

$id = $_GET['id'];
$hapus = $pdo->prepare("DELETE FROM siswa WHERE id=?");
$hapus->execute([$id]);

header("Location: tampil.php");
exit;
?>

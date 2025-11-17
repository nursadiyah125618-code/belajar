<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama_kampus'];
  $alamat = $_POST['alamat'];
  mysqli_query($conn, "INSERT INTO kampus (nama_kampus, alamat) VALUES ('$nama', '$alamat')");
  header('Location: index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Tambah Data Kampus</h2>
<form method="POST">
  <div class="mb-3">
    <label>Nama Kampus</label>
    <input type="text" name="nama_kampus" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control" required>
  </div>
  <button class="btn btn-success">Simpan</button>
  <a href="kampus/index.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

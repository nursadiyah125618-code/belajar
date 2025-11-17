<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM kampus WHERE id_kampus=$id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama_kampus'];
  $alamat = $_POST['alamat'];
  mysqli_query($conn, "UPDATE kampus SET nama_kampus='$nama', alamat='$alamat' WHERE id_kampus=$id");
  header('Location: index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Edit Data Kampus</h2>
<form method="POST">
  <div class="mb-3">
    <label>Nama Kampus</label>
    <input type="text" name="nama_kampus" class="form-control" value="<?= $row['nama_kampus'] ?>" required>
  </div>
  <div class="mb-3">
    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control" value="<?= $row['alamat'] ?>" required>
  </div>
  <button class="btn btn-success">Update</button>
  <a href="kampus/index.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

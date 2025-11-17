<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_kampus = $_POST['id_kampus'];
  $nama_prodi = $_POST['nama_prodi'];
  mysqli_query($conn, "INSERT INTO prodi (id_kampus, nama_prodi) VALUES ('$id_kampus', '$nama_prodi')");
  header('Location: prodi_index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Prodi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Tambah Program Studi</h2>
<form method="POST">
  <div class="mb-3">
    <label>Nama Kampus</label>
    <select name="id_kampus" class="form-select" required>
      <option value="">-- Pilih Kampus --</option>
      <?php
      $kampus = mysqli_query($conn, "SELECT * FROM kampus");
      while ($k = mysqli_fetch_assoc($kampus)) {
          echo "<option value='{$k['id_kampus']}'>{$k['nama_kampus']}</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control" required>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="prodi_index.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

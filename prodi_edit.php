<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM prodi WHERE id_prodi=$id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_kampus = $_POST['id_kampus'];
  $nama_prodi = $_POST['nama_prodi'];
  mysqli_query($conn, "UPDATE prodi SET id_kampus='$id_kampus', nama_prodi='$nama_prodi' WHERE id_prodi=$id");
  header('Location: prodi_index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Prodi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Edit Program Studi</h2>
<form method="POST">
  <div class="mb-3">
    <label>Nama Kampus</label>
    <select name="id_kampus" class="form-select" required>
      <?php
      $kampus = mysqli_query($conn, "SELECT * FROM kampus");
      while ($k = mysqli_fetch_assoc($kampus)) {
          $selected = ($k['id_kampus'] == $row['id_kampus']) ? 'selected' : '';
          echo "<option value='{$k['id_kampus']}' $selected>{$k['nama_kampus']}</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control" value="<?= $row['nama_prodi'] ?>" required>
  </div>

  <button class="btn btn-success">Update</button>
  <a href="prodi_index.php" class="btn btn-secondary">Kembali</a>
</form>
</body>
</html>

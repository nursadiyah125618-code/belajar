<?php
include 'config.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM profile_mahasiswa WHERE id_profile=$id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = $_POST['nama_mahasiswa'];
  $nim = $_POST['nim'];
  $jurusan = $_POST['jurusan'];

  mysqli_query($conn, 
    "UPDATE profile_mahasiswa 
     SET nama_mahasiswa='$nama', nim='$nim', jurusan='$jurusan'
     WHERE id_profile=$id");

  header('Location: profile_index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Profile Mahasiswa</h2>

<form method="POST">

  <div class="mb-3">
    <label>ID Kampus (tidak bisa diubah)</label>
    <input class="form-control" value="<?= $row['id_kampus'] ?>" readonly>
  </div>

  <div class="mb-3">
    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" value="<?= $row['nama_mahasiswa'] ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>NIM</label>
    <input type="text" name="nim" value="<?= $row['nim'] ?>" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Jurusan</label>
    <input type="text" name="jurusan" value="<?= $row['jurusan'] ?>" class="form-control" required>
  </div>

  <button class="btn btn-success">Update</button>
  <a href="profile_index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>

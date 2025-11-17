<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_kampus = $_POST['id_kampus'];
  $nama = $_POST['nama_mahasiswa'];
  $nim = $_POST['nim'];
  $jurusan = $_POST['jurusan'];

  mysqli_query($conn, 
    "INSERT INTO profile_mahasiswa (id_kampus, nama_mahasiswa, nim, jurusan) 
     VALUES ('$id_kampus', '$nama', '$nim', '$jurusan')");

  header('Location: profile_index.php');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Profile Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Tambah Profile Mahasiswa</h2>

<form method="POST">
  <div class="mb-3">
    <label>Pilih Kampus (yang belum punya profile)</label>
    <select name="id_kampus" class="form-select" required>
      <option value="">-- Pilih Kampus --</option>
      <?php
      // Ambil kampus yg belum terpakai (karena relasi one-to-one)
      $kampus = mysqli_query($conn, 
        "SELECT * FROM kampus 
         WHERE id_kampus NOT IN (SELECT id_kampus FROM profile_mahasiswa)");

      while ($k = mysqli_fetch_assoc($kampus)) {
          echo "<option value='{$k['id_kampus']}'>{$k['nama_kampus']}</option>";
      }
      ?>
    </select>
  </div>

  <div class="mb-3">
    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>NIM</label>
    <input type="text" name="nim" class="form-control" required>
  </div>

  <div class="mb-3">
    <label>Jurusan</label>
    <input type="text" name="jurusan" class="form-control" required>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="profile_index.php" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>

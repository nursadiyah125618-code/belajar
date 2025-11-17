<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profile Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Data Profile Mahasiswa</h2>

<a href="profile_create.php" class="btn btn-primary mb-3">+ Tambah Profile</a>
<a href="index.php" class="btn btn-secondary mb-3">Kembali ke Kampus</a>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nama Mahasiswa</th>
      <th>NIM</th>
      <th>Jurusan</th>
      <th>Nama Kampus</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>

  <?php
  $sql = "SELECT p.*, k.nama_kampus 
          FROM profile_mahasiswa p
          JOIN kampus k ON p.id_kampus = k.id_kampus";
  $result = mysqli_query($conn, $sql);

  while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['id_profile']}</td>
              <td>{$row['nama_mahasiswa']}</td>
              <td>{$row['nim']}</td>
              <td>{$row['jurusan']}</td>
              <td>{$row['nama_kampus']}</td>
              <td>
                <a href='profile_edit.php?id={$row['id_profile']}' class='btn btn-warning btn-sm'>Edit</a>
                <a href='profile_delete.php?id={$row['id_profile']}' class='btn btn-danger btn-sm'>Delete</a>
              </td>
            </tr>";
  }
  ?>

  </tbody>
</table>

</body>
</html>

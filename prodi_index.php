<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Prodi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Data Program Studi</h2>
<a href="prodi_create.php" class="btn btn-primary mb-3">+ Tambah Prodi</a>
<a href="index.php" class="btn btn-secondary mb-3">Kembali ke Kampus</a>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>ID Prodi</th>
      <th>Nama Prodi</th>
      <th>Nama Kampus</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $sql = "SELECT prodi.id_prodi, prodi.nama_prodi, kampus.nama_kampus 
          FROM prodi 
          JOIN kampus ON prodi.id_kampus = kampus.id_kampus";
  $result = mysqli_query($conn, $sql);
  while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>
              <td>{$row['id_prodi']}</td>
              <td>{$row['nama_prodi']}</td>
              <td>{$row['nama_kampus']}</td>
              <td>
                <a href='prodi_edit.php?id={$row['id_prodi']}' class='btn btn-warning btn-sm'>Edit</a>
                <a href='prodi_delete.php?id={$row['id_prodi']}' class='btn btn-danger btn-sm'>Delete</a>
              </td>
            </tr>";
  }
  ?>
  </tbody>
</table>

</body>
</html>

<?php
include 'config.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM profile_mahasiswa WHERE id_profile=$id");
header('Location: profile_index.php');
?>

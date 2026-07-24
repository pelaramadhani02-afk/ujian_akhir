<?php
session_start();
include "koneksi.php";

if(isset($_POST['simpan'])){

    $id_siswa = $_POST['id_siswa'];
    $nama_minat = $_POST['nama_minat'];

    mysqli_query($koneksi,"INSERT INTO minat(id_siswa,nama_minat)
    VALUES('$id_siswa','$nama_minat')");

    echo "<script>
    alert('Data Minat Berhasil Ditambahkan');
    window.location='data_minat.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Data Minat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef4ff;
}

.card{
    border:none;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>Tambah Data Minat</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>ID Siswa</label>

<input
type="number"
name="id_siswa"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nama Minat</label>

<input
type="text"
name="nama_minat"
class="form-control"
placeholder="Contoh : Sepak Bola"
required>

</div>

<div class="d-grid gap-2">

<button
type="submit"
name="simpan"
class="btn btn-primary">

Simpan

</button>

<a href="data_minat.php" class="btn btn-secondary">

Kembali

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
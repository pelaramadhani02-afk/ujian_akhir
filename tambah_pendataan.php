<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama_siswa = $_POST['nama_siswa'];
    $kelas       = $_POST['kelas'];
    $minat       = $_POST['minat'];
    $bakat       = $_POST['bakat'];
    $tanggal     = $_POST['tanggal'];

    $simpan = mysqli_query($koneksi,"INSERT INTO pendataan
    (nama_siswa,kelas,minat,bakat,tanggal)
    VALUES
    ('$nama_siswa','$kelas','$minat','$bakat','$tanggal')");

    if($simpan){
        echo "<script>
        alert('Data berhasil disimpan');
        window.location='pendataan.php';
        </script>";
    }else{
        echo "<script>
        alert('Data gagal disimpan');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Pendataan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{
    background:#eef4ff;
}

.card{
    margin-top:40px;
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-header{
    background:linear-gradient(90deg,#2563eb,#60a5fa);
    color:white;
    font-size:24px;
    font-weight:bold;
}

.btn{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

<i class="fa-solid fa-address-book"></i>

Tambah Pendataan

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Siswa</label>

<input type="text"
name="nama_siswa"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Kelas</label>

<input type="text"
name="kelas"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Minat</label>

<input type="text"
name="minat"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Bakat</label>

<input type="text"
name="bakat"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tanggal</label>

<input type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mt-4">

<button type="submit" name="simpan" class="btn btn-primary">

<i class="fa-solid fa-floppy-disk"></i>

Simpan

</button>

<a href="pendataan.php" class="btn btn-warning">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

<a href="dashboard.php" class="btn btn-secondary">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</div>

</form>

</div>

</div>

</div>

</body>
</html>
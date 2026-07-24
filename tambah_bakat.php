<?php
include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama_bakat = $_POST['nama_bakat'];

    $simpan = mysqli_query($koneksi,"INSERT INTO bakat(nama_bakat)
    VALUES('$nama_bakat')");

    if($simpan){
        echo "<script>
        alert('Data berhasil ditambahkan');
        window.location='data_bakat.php';
        </script>";
    }else{
        echo "<script>
        alert('Data gagal ditambahkan');
        </script>";
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<title>Tambah Data Bakat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef4ff;
}

.card{
margin-top:50px;
border:none;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-header{
background:#4f7cff;
color:white;
font-size:24px;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

Tambah Data Bakat

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Bakat</label>

<input type="text"
name="nama_bakat"
class="form-control"
required>

</div>

<button type="submit"
name="simpan"
class="btn btn-primary">

Simpan

</button>

<a href="data_bakat.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>
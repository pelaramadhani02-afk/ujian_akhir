<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit();
}

include "koneksi.php";

$query = mysqli_query($koneksi,"SELECT * FROM minat ORDER BY id_minat ASC");

if(!$query){
    die("Query Error : ".mysqli_error($koneksi));
}

$jumlah = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Minat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand">

<i class="fa-solid fa-school"></i>

Sistem Informasi Pendataan Minat dan Bakat

</a>

<a href="dashboard.php" class="btn btn-light">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header d-flex justify-content-between align-items-center">

<h3>

<i class="fa-solid fa-heart"></i>

Data Minat

</h3>

<a href="tambah_minat.php" class="btn btn-light">

<i class="fa-solid fa-plus"></i>

Tambah Data

</a>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-5">

<input
type="text"
id="cari"
class="form-control"
placeholder="Cari Minat...">

</div>

<div class="col-md-7 text-end">

<span class="badge bg-primary">

Total Data :

<?php echo $jumlah; ?>

</span>

</div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle text-center" id="tabel">

<thead>

<tr>

<th width="70">No</th>

<th>ID Siswa</th>

<th>Nama Minat</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

mysqli_data_seek($query,0);

while($data=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $data['id_siswa']; ?></td>

<td>

<span class="badge bg-success">

<?php echo $data['nama_minat']; ?>

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

document.getElementById("cari").addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let rows=document.querySelectorAll("#tabel tbody tr");

rows.forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(value)?"":"none";

});

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
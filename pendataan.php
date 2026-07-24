<?php
include "koneksi.php";

$query=mysqli_query($koneksi,"SELECT * FROM pendataan ORDER BY id_pendataan DESC");

$total=mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Pendataan Minat dan Bakat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

body{
background:#eef5ff;
font-family:Arial,sans-serif;
}

.card{
margin-top:30px;
border:none;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-header{
background:linear-gradient(90deg,#2563eb,#60a5fa);
color:white;
font-size:24px;
font-weight:bold;
}

.table thead{
background:#2563eb;
color:white;
}

.table tbody tr:hover{
background:#edf5ff;
}

.btn{
border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header d-flex justify-content-between">

<span>

<i class="fa-solid fa-address-book"></i>

Pendataan Minat dan Bakat

</span>

<div>

<a href="dashboard.php" class="btn btn-light">

<i class="fa-solid fa-house"></i>

Dashboard

</a>

<a href="tambah_pendataan.php" class="btn btn-success">

<i class="fa-solid fa-plus"></i>

Tambah

</a>

</div>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-6">

<input type="text"

id="cari"

class="form-control"

placeholder="Cari Data...">

</div>

<div class="col-md-6 text-end">

<span class="badge bg-primary fs-6">

Total Data :

<?= $total; ?>

</span>

</div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center align-middle" id="tabel">

<thead>

<tr>

<th>No</th>

<th>Nama Siswa</th>

<th>Kelas</th>

<th>Minat</th>

<th>Bakat</th>

<th>Tanggal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($data=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_siswa']; ?></td>

<td><?= $data['kelas']; ?></td>

<td><?= $data['minat']; ?></td>

<td><?= $data['bakat']; ?></td>

<td><?= $data['tanggal']; ?></td>

<td>

<a href="edit_pendataan.php?id=<?= $data['id_pendataan']; ?>" class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

</a>

<a href="hapus_pendataan.php?id=<?= $data['id_pendataan']; ?>" class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus data?')">

<i class="fa-solid fa-trash"></i>

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>
</div>

</div>

</div>

</div>

<footer class="text-center mt-4 mb-3">

<hr>

<p>

<b>Sistem Informasi Pendataan Minat dan Bakat Siswa</b>

<br>

SMA Negeri 1 Ranah Pesisir

<br>

© <?= date('Y'); ?>

</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

//==============================
// PENCARIAN DATA
//==============================

document.getElementById("cari").addEventListener("keyup", function(){

let filter = this.value.toLowerCase();

let rows = document.querySelectorAll("#tabel tbody tr");

rows.forEach(function(row){

let text = row.innerText.toLowerCase();

if(text.indexOf(filter) > -1){

row.style.display = "";

}else{

row.style.display = "none";

}

});

});

//==============================
// EFEK HOVER
//==============================

let tr = document.querySelectorAll("#tabel tbody tr");

tr.forEach(function(row){

row.addEventListener("mouseenter",function(){

this.style.background="#eef5ff";

});

row.addEventListener("mouseleave",function(){

this.style.background="";

});

});

</script>

</body>

</html>
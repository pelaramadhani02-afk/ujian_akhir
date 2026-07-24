<?php
include "koneksi.php";
$query=mysqli_query($koneksi,"SELECT * FROM pendataan ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pendataan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#edf3ff;
    font-family:Arial;
}

.container{
    margin-top:30px;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.header{
    display:flex;
    align-items:center;
    border-bottom:4px solid #0d6efd;
    padding-bottom:15px;
    margin-bottom:20px;
}

.logo{
    width:90px;
    margin-right:20px;
}

.sekolah{
    flex:1;
    text-align:center;
}

.sekolah h2{
    margin:0;
    font-weight:bold;
}

.sekolah h5{
    margin:5px 0;
}

.judul{
    text-align:center;
    font-weight:bold;
    margin:20px 0;
    text-transform:uppercase;
}

.table th{
    background:#0d6efd;
    color:white;
}

.table td,.table th{
    text-align:center;
    vertical-align:middle;
}

.footer{
    margin-top:60px;
}

.ttd{
    width:300px;
    float:right;
    text-align:center;
}

@media print{

body{
background:white;
}

.btn{
display:none;
}

}

</style>

</head>

<body>

<div class="container">

<div class="card p-5">

<div class="header">

<img src="logo.png" class="logo">

<div class="sekolah">

<h2>SMA NEGERI 1 RANAH PESISIR</h2>

<h5>Sistem Informasi Pendataan Minat dan Bakat Siswa</h5>

<p>Jl. Pendidikan No.1 Ranah Pesisir</p>

</div>

</div>

<div class="judul">

<h3>LAPORAN DATA MINAT DAN BAKAT SISWA</h3>

<p>Tanggal Cetak :
<?= date('d F Y'); ?></p>

</div>

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Nama Siswa</th>

<th>Kelas</th>

<th>Minat</th>

<th>Bakat</th>

<th>Tanggal</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
while($d=mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_siswa']; ?></td>

<td><?= $d['kelas']; ?></td>

<td><?= $d['minat']; ?></td>

<td><?= $d['bakat']; ?></td>

<td><?= date('d-m-Y',strtotime($d['tanggal'])); ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<div class="mt-4">

<a href="dashboard.php" class="btn btn-primary">

Dashboard

</a>

<a href="pendataan.php" class="btn btn-warning">

Kembali

</a>

<button onclick="window.print()" class="btn btn-success">

Cetak Laporan

</button>

</div>

<div class="footer">

<div class="ttd">

Ranah Pesisir,
<?= date('d F Y'); ?>

<br><br><br><br>

<b>Pela Rahmadani</b>

<br>

Administrator

</div>

<div style="clear:both;"></div>

</div>

</div>

</div>

</body>

</html>
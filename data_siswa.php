<?php
session_start();
include "koneksi.php";

// Mengambil data siswa beserta nama kelas
$query = mysqli_query($koneksi, "
SELECT siswa.*, kelas.nama_kelas
FROM siswa
LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
ORDER BY siswa.nama_siswa ASC
");

if(!$query){
    die("Query Error : ".mysqli_error($koneksi));
}

$total_siswa = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Siswa | SIMBAS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#eef4ff;
}

/* ==========================
SIDEBAR
========================== */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:250px;
    height:100%;
    background:linear-gradient(180deg,#2563eb,#60a5fa);
    overflow:auto;
    box-shadow:5px 0 20px rgba(0,0,0,.08);
}

.logo{
    text-align:center;
    color:white;
    padding:30px 20px;
}

.logo i{
    font-size:45px;
}

.logo h3{
    margin-top:10px;
    font-weight:bold;
}

.logo p{
    font-size:13px;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin:8px 12px;
}

.sidebar ul li a{
    display:block;
    color:white;
    text-decoration:none;
    padding:14px 18px;
    border-radius:12px;
    transition:.3s;
}

.sidebar ul li.active a,
.sidebar ul li a:hover{
    background:white;
    color:#2563eb;
    font-weight:600;
}

.sidebar ul li i{
    width:25px;
}

/* ==========================
MAIN
========================== */

.main{
    margin-left:250px;
}

/* ==========================
HEADER
========================== */

.header{
    background:white;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.header h3{
    color:#2563eb;
    font-weight:bold;
}

.admin{
    font-size:18px;
    font-weight:600;
    color:#666;
}

/* ==========================
CONTENT
========================== */

.content{
    padding:30px;
}

/* ==========================
CARD
========================== */

.card-info{
    border:none;
    border-radius:20px;
    background:linear-gradient(135deg,#2563eb,#60a5fa);
    color:white;
    box-shadow:0 15px 30px rgba(37,99,235,.20);
}

.card-info .card-body{
    padding:30px;
}

.card-info h2{
    font-size:45px;
    font-weight:bold;
}

.card-info i{
    float:right;
    font-size:55px;
    opacity:.25;
}

/* ==========================
TABLE
========================== */

.table-card{
    background:white;
    margin-top:30px;
    border-radius:20px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.06);
}

.table thead{
    background:#2563eb;
    color:white;
}

.table thead th{
    padding:15px;
}

.table td{
    vertical-align:middle;
}

.search-box{
    margin:20px 0;
}

.search-box input{
    border-radius:10px;
    height:48px;
}

.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.badge{
    font-size:14px;
    padding:8px 12px;
}

@media(max-width:768px){

.sidebar{
    width:75px;
}

.sidebar span{
    display:none;
}

.main{
    margin-left:75px;
}

.logo h3,
.logo p{
    display:none;
}

}

</style>

</head>

<body>
    <!-- ===========================
SIDEBAR
=========================== -->

<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-school"></i>

        <h3>SIMBAS</h3>

        <p>SMA Negeri 1 Ranah Pesisir</p>

    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="data_kelas.php">
                <i class="fa-solid fa-building"></i>
                <span>Data Kelas</span>
            </a>
        </li>

        <li class="active">
            <a href="data_siswa.php">
                <i class="fa-solid fa-user-graduate"></i>
                <span>Data Siswa</span>
            </a>
        </li>

        <li>
            <a href="data_minat.php">
                <i class="fa-solid fa-heart"></i>
                <span>Data Minat</span>
            </a>
        </li>

        <li>
            <a href="data_bakat.php">
                <i class="fa-solid fa-star"></i>
                <span>Data Bakat</span>
            </a>
        </li>

        <li>
            <a href="pendataan.php">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Pendataan</span>
            </a>
        </li>

        <li>
            <a href="laporan.php">
                <i class="fa-solid fa-file-lines"></i>
                <span>Laporan</span>
            </a>
        </li>

        <li>
            <a href="logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>

</div>

<!-- ===========================
MAIN
=========================== -->

<div class="main">

    <div class="header">

        <div>

            <h3>

                <i class="fa-solid fa-user-graduate"></i>

                Data Siswa

            </h3>

            <small class="text-muted">

                Sistem Informasi Pendataan Minat dan Bakat Siswa

            </small>

        </div>

        <div class="admin">

            <i class="fa-solid fa-user"></i>

            Administrator

        </div>

    </div>

<!-- ===========================
CONTENT
=========================== -->

<div class="content">

<div class="row mb-4">

<div class="col-md-4">

<div class="card card-info">

<div class="card-body">

<i class="fa-solid fa-users"></i>

<h2><?= $total_siswa; ?></h2>

<p>Total Data Siswa</p>

</div>

</div>

</div>

</div>

<div class="table-card">

<div class="d-flex justify-content-between align-items-center mb-3">

<h4 class="fw-bold text-primary">

<i class="fa-solid fa-table"></i>

Data Siswa

</h4>

<a href="tambah_siswa.php" class="btn btn-primary">

<i class="fa-solid fa-plus"></i>

Tambah Siswa

</a>

</div>

<div class="search-box">

<input
type="text"
id="search"
class="form-control"
placeholder="Cari nama siswa, NIS atau kelas...">

</div>

<div class="table-responsive">

<table class="table table-hover align-middle" id="myTable">

<thead>

<tr>

<th width="60">No</th>

<th>NIS</th>

<th>Nama Siswa</th>

<th>JK</th>

<th>Kelas</th>

<th>Alamat</th>

<th>No HP</th>

<th width="170">Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = 1;

while($data = mysqli_fetch_assoc($query)){

?>
<tr>

    <td><?= $no++; ?></td>

    <td>
        <span class="badge bg-secondary">
            <?= htmlspecialchars($data['nis']); ?>
        </span>
    </td>

    <td>
        <strong><?= htmlspecialchars($data['nama_siswa']); ?></strong>
    </td>

    <td>

        <?php if($data['jk']=="L"){ ?>

            <span class="badge bg-primary">
                Laki-laki
            </span>

        <?php }else{ ?>

            <span class="badge bg-danger">
                Perempuan
            </span>

        <?php } ?>

    </td>

    <td>

        <span class="badge bg-success">

            <?= htmlspecialchars($data['nama_kelas']); ?>

        </span>

    </td>

    <td><?= htmlspecialchars($data['alamat']); ?></td>

    <td><?= htmlspecialchars($data['no_hp']); ?></td>

    <td>

        <a href="edit_siswa.php?nis=<?= urlencode($data['nis']); ?>"
           class="btn btn-warning btn-sm">

            <i class="fa-solid fa-pen"></i>

            Edit

        </a>

        <a href="hapus_siswa.php?nis=<?= urlencode($data['nis']); ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus data siswa ini?')">

            <i class="fa-solid fa-trash"></i>

            Hapus

        </a>

    </td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</div>

</div>
        <!-- End Table Card -->

    </div>

    <!-- End Content -->

</div>

<!-- End Main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ===================================
// PENCARIAN DATA SISWA
// ===================================

const search = document.getElementById("search");

search.addEventListener("keyup", function(){

    let keyword = this.value.toLowerCase();

    let rows = document.querySelectorAll("#myTable tbody tr");

    rows.forEach(function(row){

        let text = row.textContent.toLowerCase();

        if(text.indexOf(keyword) > -1){

            row.style.display = "";

        }else{

            row.style.display = "none";

        }

    });

});


// ===================================
// EFEK HOVER CARD
// ===================================

const infoCard = document.querySelector(".card-info");

if(infoCard){

infoCard.addEventListener("mouseenter", function(){

    this.style.transform="translateY(-6px)";
    this.style.transition=".3s";

});

infoCard.addEventListener("mouseleave", function(){

    this.style.transform="translateY(0px)";

});

}


// ===================================
// WARNA BARIS TABEL
// ===================================

const rows = document.querySelectorAll("#myTable tbody tr");

rows.forEach(function(row,index){

    if(index%2==0){

        row.style.background="#ffffff";

    }else{

        row.style.background="#f8fbff";

    }

});

</script>


<footer class="text-center mt-5 mb-4">

<hr>

<h5 style="color:#2563eb;font-weight:bold;">

Sistem Informasi Pendataan Minat dan Bakat Siswa

</h5>

<p class="text-secondary">

SMA Negeri 1 Ranah Pesisir

</p>

<p class="text-muted">

© <?= date('Y'); ?> SIMBAS | All Rights Reserved

</p>

</footer>

</body>

</html>
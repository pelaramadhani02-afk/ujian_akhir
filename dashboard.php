<?php
session_start();
require_once "koneksi.php";

// Cek Login
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    header("Location: login.php");
    exit();
}

$nama = $_SESSION['nama'];

// Menghitung jumlah data
$jmlSiswa = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM siswa"));
$jmlKelas = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM kelas"));
$jmlMinat = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM minat"));
$jmlBakat = mysqli_num_rows(mysqli_query($koneksi,"SELECT * FROM bakat"));

date_default_timezone_set("Asia/Jakarta");

$tanggal = date("d F Y");
$jam = date("H:i");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin | SIMBAS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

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

/*==========================
SIDEBAR
===========================*/

.sidebar{

    position:fixed;

    width:260px;

    height:100vh;

    background:linear-gradient(180deg,#0d6efd,#4f8cff);

    color:white;

    left:0;

    top:0;

    box-shadow:5px 0 20px rgba(0,0,0,.15);

}

.logo{

    text-align:center;

    padding:30px 20px;

    border-bottom:1px solid rgba(255,255,255,.2);

}

.logo img{

    width:90px;

    height:90px;

    border-radius:50%;

    background:white;

    padding:8px;

}

.logo h4{

    margin-top:15px;

    font-weight:bold;

}

.logo p{

    font-size:13px;

}

.sidebar ul{

    list-style:none;

    padding:15px;

}

.sidebar ul li{

    margin-bottom:10px;

}

.sidebar ul li a{

    display:block;

    color:white;

    text-decoration:none;

    padding:14px 18px;

    border-radius:12px;

    transition:.3s;

}

.sidebar ul li a:hover{

    background:white;

    color:#0d6efd;

}

.sidebar ul li a i{

    width:28px;

}

/*==========================
CONTENT
===========================*/

.content{

    margin-left:260px;

    padding:30px;

}

/*==========================
TOPBAR
===========================*/

.topbar{

    background:white;

    border-radius:18px;

    padding:20px 30px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    box-shadow:0 10px 25px rgba(0,0,0,.08);

}

.topbar h3{

    color:#0d6efd;

    font-weight:700;

}

.topbar span{

    color:#777;

}

.admin{

    text-align:right;

}

.admin h5{

    margin:0;

    font-weight:bold;

}

.admin small{

    color:#666;

}

/*==========================
WELCOME
===========================*/

.welcome{

    margin-top:30px;

    background:linear-gradient(135deg,#0d6efd,#5ca8ff);

    border-radius:20px;

    color:white;

    padding:35px;

    box-shadow:0 10px 30px rgba(0,0,0,.15);

}

.welcome h2{

    font-weight:700;

}

.welcome p{

    margin-top:10px;

}

/*==========================
CARD STATISTIK
===========================*/

.card-dashboard{

    border:none;

    border-radius:20px;

    overflow:hidden;

    transition:.3s;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

}

.card-dashboard:hover{

    transform:translateY(-8px);

}

.card-dashboard .card-body{

    padding:30px;

}

.icon{

    width:70px;

    height:70px;

    border-radius:50%;

    display:flex;

    justify-content:center;

    align-items:center;

    color:white;

    font-size:30px;

    margin-bottom:20px;

}

</style>

</head>

<body>
    <!-- =========================
SIDEBAR
========================= -->

<div class="sidebar">

    <div class="logo">

        <img src="logo.jpg" alt="Logo">

        <h4>SIMBAS</h4>

        <p>Sistem Informasi Pendataan Minat dan Bakat Siswa</p>

    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="data_kelas.php">
                <i class="fa-solid fa-school"></i>
                Data Kelas
            </a>
        </li>

        <li>
            <a href="data_siswa.php">
                <i class="fa-solid fa-user-graduate"></i>
                Data Siswa
            </a>
        </li>

        <li>
            <a href="data_minat.php">
                <i class="fa-solid fa-heart"></i>
                Data Minat
            </a>
        </li>

        <li>
            <a href="data_bakat.php">
                <i class="fa-solid fa-star"></i>
                Data Bakat
            </a>
        </li>

        <li>
            <a href="pendataan.php">
                <i class="fa-solid fa-clipboard-list"></i>
                Pendataan
            </a>
        </li>

        <li>
            <a href="laporan.php">
                <i class="fa-solid fa-file-lines"></i>
                Laporan
            </a>
        </li>

        <li>
            <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- =========================
CONTENT
========================= -->

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <h3>Dashboard Administrator</h3>

            <span>
                SMA Negeri 1 Ranah Pesisir
            </span>

        </div>

        <div class="admin">

            <h5>

                <i class="fa-solid fa-circle-user"></i>

                <?= htmlspecialchars($nama); ?>

            </h5>

            <small>

                <i class="fa-solid fa-calendar-days"></i>

                <?= $tanggal; ?>

                |

                <i class="fa-solid fa-clock"></i>

                <?= $jam; ?> WIB

            </small>

        </div>

    </div>

    <!-- WELCOME -->

    <div class="welcome">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h2>

                    Selamat Datang,
                    <?= htmlspecialchars($nama); ?>

                </h2>

                <p>

                    Selamat datang di Sistem Informasi Pendataan
                    Minat dan Bakat Siswa (SIMBAS)
                    SMA Negeri 1 Ranah Pesisir.

                    Melalui dashboard ini Administrator dapat
                    mengelola data kelas, data siswa,
                    data minat, data bakat,
                    pendataan siswa serta mencetak laporan.

                </p>

            </div>

            <div class="col-lg-4 text-end">

                <i class="fa-solid fa-school"
                   style="font-size:120px;opacity:.25;"></i>

            </div>

        </div>

    </div>

    <!-- STATISTIK -->

    <div class="row mt-4 g-4">

        <div class="col-lg-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="icon bg-primary">

                        <i class="fa-solid fa-user-graduate"></i>

                    </div>

                    <h2><?= $jmlSiswa; ?></h2>

                    <h5>Total Siswa</h5>

                    <small class="text-muted">
                        Jumlah seluruh siswa
                    </small>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="icon bg-success">

                        <i class="fa-solid fa-school"></i>

                    </div>

                    <h2><?= $jmlKelas; ?></h2>

                    <h5>Total Kelas</h5>

                    <small class="text-muted">
                        Jumlah seluruh kelas
                    </small>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="icon bg-danger">

                        <i class="fa-solid fa-heart"></i>

                    </div>

                    <h2><?= $jmlMinat; ?></h2>

                    <h5>Data Minat</h5>

                    <small class="text-muted">
                        Total data minat siswa
                    </small>

                </div>

            </div>

        </div>

        <div class="col-lg-3">

            <div class="card card-dashboard">

                <div class="card-body">

                    <div class="icon bg-warning">

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <h2><?= $jmlBakat; ?></h2>

                    <h5>Data Bakat</h5>

                    <small class="text-muted">
                        Total data bakat siswa
                    </small>

                </div>

            </div>

        </div>

    </div>
    <!-- =========================
QUICK MENU
========================= -->

<div class="row mt-5">

    <div class="col-12">

        <h4 class="fw-bold text-primary mb-4">

            <i class="fa-solid fa-table-cells-large"></i>

            Menu Utama

        </h4>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <a href="data_kelas.php" class="text-decoration-none">

            <div class="card card-dashboard text-center">

                <div class="card-body">

                    <div class="icon bg-primary mx-auto">

                        <i class="fa-solid fa-school"></i>

                    </div>

                    <h5>Data Kelas</h5>

                    <p class="text-muted">

                        Mengelola seluruh data kelas siswa.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <a href="data_siswa.php" class="text-decoration-none">

            <div class="card card-dashboard text-center">

                <div class="card-body">

                    <div class="icon bg-success mx-auto">

                        <i class="fa-solid fa-user-graduate"></i>

                    </div>

                    <h5>Data Siswa</h5>

                    <p class="text-muted">

                        Mengelola seluruh data siswa.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <a href="data_minat.php" class="text-decoration-none">

            <div class="card card-dashboard text-center">

                <div class="card-body">

                    <div class="icon bg-danger mx-auto">

                        <i class="fa-solid fa-heart"></i>

                    </div>

                    <h5>Data Minat</h5>

                    <p class="text-muted">

                        Mengelola data minat siswa.

                    </p>

                </div>

            </div>

        </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

        <a href="data_bakat.php" class="text-decoration-none">

            <div class="card card-dashboard text-center">

                <div class="card-body">

                    <div class="icon bg-warning mx-auto">

                        <i class="fa-solid fa-star"></i>

                    </div>

                    <h5>Data Bakat</h5>

                    <p class="text-muted">

                        Mengelola data bakat siswa.

                    </p>

                </div>

            </div>

        </a>

    </div>

</div>

<!-- =========================
GRAFIK
========================= -->

<div class="row mt-4">

    <div class="col-lg-8">

        <div class="card card-dashboard">

            <div class="card-header bg-white">

                <h5 class="fw-bold text-primary">

                    <i class="fa-solid fa-chart-column"></i>

                    Statistik Data

                </h5>

            </div>

            <div class="card-body">

                <canvas id="grafikData" height="120"></canvas>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card card-dashboard h-100">

            <div class="card-header bg-white">

                <h5 class="fw-bold text-primary">

                    <i class="fa-solid fa-circle-info"></i>

                    Informasi Sekolah

                </h5>

            </div>

            <div class="card-body">

                <p>

                    <strong>Nama Sekolah</strong><br>

                    SMA Negeri 1 Ranah Pesisir

                </p>

                <hr>

                <p>

                    <strong>Aplikasi</strong><br>

                    SIMBAS

                </p>

                <hr>

                <p>

                    <strong>Versi</strong><br>

                    1.0

                </p>

                <hr>

                <p>

                    <strong>Status</strong><br>

                    <span class="badge bg-success">

                        Sistem Aktif

                    </span>

                </p>

            </div>

        </div>

    </div>

</div>

<!-- =========================
FOOTER
========================= -->

<footer class="mt-5">

<hr>

<div class="text-center">

<h4 class="text-primary fw-bold">

Sistem Informasi Pendataan Minat dan Bakat Siswa

</h4>

<p>

SMA Negeri 1 Ranah Pesisir

</p>

<p class="text-muted">

© <?= date('Y'); ?> SIMBAS | All Rights Reserved

</p>

</div>

</footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('grafikData');

new Chart(ctx, {

type: 'bar',

data: {

labels: ['Siswa','Kelas','Minat','Bakat'],

datasets: [{

label:'Jumlah Data',

data:[

<?= $jmlSiswa ?>,

<?= $jmlKelas ?>,

<?= $jmlMinat ?>,

<?= $jmlBakat ?>

],

backgroundColor:[

'#0d6efd',

'#198754',

'#dc3545',

'#ffc107'

],

borderRadius:8

}]

},

options:{

responsive:true,

plugins:{

legend:{

display:false

}

},

scales:{

y:{

beginAtZero:true

}

}

}

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

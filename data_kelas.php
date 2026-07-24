<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

// Ambil data kelas
$query = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY id_kelas DESC");

if (!$query) {
    die("Query Error : " . mysqli_error($koneksi));
}

// Hitung jumlah kelas
$total_kelas = mysqli_num_rows($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Kelas | Sistem Informasi Minat & Bakat</title>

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

/* Sidebar */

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
    font-size:50px;
}

.logo h3{
    margin-top:10px;
    font-weight:700;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin:8px 15px;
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

/* Main */

.main{
    margin-left:250px;
}

/* Header */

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
    font-weight:700;
}

.admin{
    font-weight:600;
    color:#555;
}

/* Content */

.content{
    padding:30px;
}

/* Card */

.info-card{
    border:none;
    border-radius:20px;
    background:linear-gradient(135deg,#2563eb,#60a5fa);
    color:white;
    box-shadow:0 15px 30px rgba(37,99,235,.2);
}

.info-card .card-body{
    padding:30px;
}

.info-card h2{
    font-size:45px;
    font-weight:bold;
}

.info-card i{
    font-size:55px;
    opacity:.25;
    float:right;
}

/* Table */

.table-card{
    background:white;
    border-radius:20px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 10px 25px rgba(0,0,0,.05);
}

.table thead{
    background:#2563eb;
    color:white;
}

.table thead th{
    padding:15px;
}

.table tbody td{
    vertical-align:middle;
}

.btn-primary{
    background:#2563eb;
    border:none;
}

.btn-primary:hover{
    background:#1d4ed8;
}

.search-box{
    margin:20px 0;
}

.search-box input{
    border-radius:10px;
}

</style>

</head>

<body>
    <!-- ===================== SIDEBAR ===================== -->

<div class="sidebar">

    <div class="logo">

        <i class="fa-solid fa-school"></i>

        <h3>SIMBAS</h3>

        <small>SMA Negeri 1 Ranah Pesisir</small>

    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li class="active">
            <a href="data_kelas.php">
                <i class="fa-solid fa-building"></i>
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
            <a href="logout.php"
               onclick="return confirm('Yakin ingin logout?')">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- ===================== MAIN ===================== -->

<div class="main">

    <div class="header">

        <div>

            <h3>

                <i class="fa-solid fa-building"></i>

                Data Kelas

            </h3>

            <small class="text-muted">

                Kelola seluruh data kelas siswa

            </small>

        </div>

        <div class="admin">

            <i class="fa-solid fa-user-circle"></i>

            <?= isset($_SESSION['nama']) ? $_SESSION['nama'] : "Administrator"; ?>

        </div>

    </div>

    <div class="content">

        <!-- CARD TOTAL -->

        <div class="row">

            <div class="col-md-4">

                <div class="card info-card">

                    <div class="card-body">

                        <i class="fa-solid fa-building"></i>

                        <h2><?= $total_kelas; ?></h2>

                        <h5>Total Data Kelas</h5>

                    </div>

                </div>

            </div>

        </div>

        <!-- TABEL -->

        <div class="table-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h4 class="fw-bold text-primary">

                    <i class="fa-solid fa-table"></i>

                    Data Kelas

                </h4>

                <a href="tambah_kelas.php" class="btn btn-primary">

                    <i class="fa-solid fa-plus"></i>

                    Tambah Kelas

                </a>

            </div>

            <!-- PENCARIAN -->

            <div class="search-box">

                <input type="text"
                       id="search"
                       class="form-control"
                       placeholder="Cari nama kelas...">

            </div>

            <div class="table-responsive">

                <table class="table table-hover" id="myTable">

                    <thead>

                        <tr>

                            <th width="70">No</th>

                            <th>Nama Kelas</th>

                            <th>Wali Kelas</th>

                            <th>Jumlah Siswa</th>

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
        <span class="badge bg-primary fs-6">
            <?= htmlspecialchars($data['nama_kelas']); ?>
        </span>
    </td>

    <td>
        <i class="fa-solid fa-user text-success"></i>
        <?= htmlspecialchars($data['wali_kelas']); ?>
    </td>

    <td>
        <span class="badge bg-success">
            <?= $data['jumlah_siswa']; ?> Siswa
        </span>
    </td>

    <td>

        <a href="edit_kelas.php?id=<?= $data['id_kelas']; ?>" class="btn btn-warning btn-sm">
            <i class="fa-solid fa-pen"></i> Edit
        </a>

        <a href="hapus_kelas.php?id=<?= $data['id_kelas']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus data kelas ini?')">
            <i class="fa-solid fa-trash"></i> Hapus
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
            </tbody>

        </table>

    </div>

</div>

</div>

<!-- End Content -->

</div>

<!-- End Main -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==========================
// PENCARIAN DATA KELAS
// ==========================

document.getElementById("search").addEventListener("keyup", function(){

    let filter = this.value.toLowerCase();

    let tr = document.querySelectorAll("#myTable tbody tr");

    tr.forEach(function(row){

        let text = row.innerText.toLowerCase();

        if(text.indexOf(filter) > -1){

            row.style.display = "";

        }else{

            row.style.display = "none";

        }

    });

});

// ==========================
// ANIMASI CARD
// ==========================

const card = document.querySelector(".info-card");

card.addEventListener("mouseenter", function(){

    this.style.transform = "translateY(-8px)";
    this.style.transition = "0.3s";

});

card.addEventListener("mouseleave", function(){

    this.style.transform = "translateY(0px)";

});

// ==========================
// WARNA SELANG-SELING TABEL
// ==========================

let rows = document.querySelectorAll("#myTable tbody tr");

rows.forEach(function(row,index){

    if(index % 2 == 0){

        row.style.background = "#ffffff";

    }else{

        row.style.background = "#f8fbff";

    }

});

</script>

<footer class="text-center mt-5 mb-3">

<hr>

<h6 class="text-primary">

Sistem Informasi Pendataan Minat dan Bakat Siswa

</h6>

<p>

SMA Negeri 1 Ranah Pesisir

</p>

<small>

© <?= date('Y'); ?> All Rights Reserved

</small>

</footer>

</body>

</html>
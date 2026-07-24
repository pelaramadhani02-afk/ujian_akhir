<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM bakat ORDER BY id_bakat ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Data Bakat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>
body{
    background:#eef4ff;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.card-header{
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:white;
    font-size:24px;
    font-weight:bold;
}

.table thead{
    background:#2563eb;
    color:white;
}

.table tbody tr:hover{
    background:#eaf2ff;
}

.btn{
    border-radius:10px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<div>
<i class="fa-solid fa-star"></i>
Data Bakat
</div>

<div>

<a href="dashboard.php" class="btn btn-light">
<i class="fa-solid fa-house"></i>
Dashboard
</a>

<a href="tambah_bakat.php" class="btn btn-success">
<i class="fa-solid fa-plus"></i>
Tambah
</a>

</div>

</div>

<div class="card-body">

<div class="row mb-3">

<div class="col-md-6">

<input
type="text"
id="cari"
class="form-control"
placeholder="Cari Nama Bakat...">

</div>

<div class="col-md-6 text-end">

<span class="badge bg-primary fs-6">

Total Data :
<?= mysqli_num_rows($query); ?>

</span>

</div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-hover text-center align-middle" id="tabel">

<thead>

<tr>

<th>No</th>
<th>Nama Bakat</th>
<th width="220">Aksi</th>

</tr>

</thead>

<tbody>

<?php
$no=1;
mysqli_data_seek($query,0);

while($data=mysqli_fetch_assoc($query)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $data['nama_bakat']; ?></td>

<td>

<a href="edit_bakat.php?id=<?= $data['id_bakat']; ?>" class="btn btn-warning btn-sm">

<i class="fa-solid fa-pen"></i>

Edit

</a>

<a href="hapus_bakat.php?id=<?= $data['id_bakat']; ?>" class="btn btn-danger btn-sm"

onclick="return confirm('Yakin ingin menghapus data ini?')">

<i class="fa-solid fa-trash"></i>

Hapus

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

<script>

document.getElementById("cari").addEventListener("keyup",function(){

let filter=this.value.toLowerCase();

let rows=document.querySelectorAll("#tabel tbody tr");

rows.forEach(function(row){

row.style.display=row.innerText.toLowerCase().includes(filter) ? "" : "none";

});

});

</script>

</body>
</html>
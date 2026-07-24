<?php
include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: data_bakat.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($koneksi,"SELECT * FROM bakat WHERE id_bakat='$id'");
$data = mysqli_fetch_assoc($query);

if(!$data){
    echo "<script>
    alert('Data tidak ditemukan');
    window.location='data_bakat.php';
    </script>";
    exit;
}

if(isset($_POST['update'])){

    $nama_bakat = $_POST['nama_bakat'];

    $update = mysqli_query($koneksi,"
    UPDATE bakat
    SET nama_bakat='$nama_bakat'
    WHERE id_bakat='$id'
    ");

    if($update){

        echo "<script>
        alert('Data berhasil diubah');
        window.location='data_bakat.php';
        </script>";

    }else{

        echo "<script>
        alert('Data gagal diubah');
        </script>";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Data Bakat</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef4ff;
font-family:Arial,sans-serif;
}

.card{
margin-top:50px;
border:none;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-header{
background:#4f7cff;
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

Edit Data Bakat

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Nama Bakat</label>

<input
type="text"
name="nama_bakat"
class="form-control"
value="<?= $data['nama_bakat']; ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Simpan Perubahan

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
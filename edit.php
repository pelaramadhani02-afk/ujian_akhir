<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

// Cek ID
if(!isset($_GET['id'])){
    header("Location: data_kelas.php");
    exit();
}

$id = intval($_GET['id']);

// Ambil data kelas
$query = mysqli_query($koneksi,"SELECT * FROM kelas WHERE id_kelas='$id'");

if(mysqli_num_rows($query)==0){
    echo "<script>
    alert('Data tidak ditemukan');
    window.location='data_kelas.php';
    </script>";
    exit();
}

$data = mysqli_fetch_assoc($query);

// Proses Update
if(isset($_POST['update'])){

    $nama_kelas = mysqli_real_escape_string($koneksi,$_POST['nama_kelas']);

    if(empty($nama_kelas)){

        echo "<script>
        alert('Nama kelas tidak boleh kosong!');
        </script>";

    }else{

        $cek = mysqli_query($koneksi,"
        SELECT * FROM kelas
        WHERE nama_kelas='$nama_kelas'
        AND id_kelas != '$id'
        ");

        if(mysqli_num_rows($cek)>0){

            echo "<script>
            alert('Nama kelas sudah digunakan!');
            </script>";

        }else{

            mysqli_query($koneksi,"
            UPDATE kelas
            SET nama_kelas='$nama_kelas'
            WHERE id_kelas='$id'
            ");

            echo "<script>
            alert('Data berhasil diubah');
            window.location='data_kelas.php';
            </script>";

            exit();

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Data Kelas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand">

<i class="fa-solid fa-school"></i>

Sistem Informasi Minat dan Bakat

</a>

<a href="data_kelas.php" class="btn btn-light">

<i class="fa-solid fa-arrow-left"></i>

Kembali

</a>

</div>

</nav>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-7">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-warning text-white">

<h3>

<i class="fa-solid fa-pen-to-square"></i>

Edit Data Kelas

</h3>

</div>

<div class="card-body">

<form method="POST">
    <div class="mb-3">

    <label class="form-label fw-bold">

        Nama Kelas

    </label>

    <input
        type="text"
        name="nama_kelas"
        class="form-control"
        value="<?php echo htmlspecialchars($data['nama_kelas']); ?>"
        placeholder="Masukkan Nama Kelas"
        required>

</div>

<div class="d-flex gap-2">

    <button type="submit"
            name="update"
            class="btn btn-warning text-white">

        <i class="fa-solid fa-floppy-disk"></i>

        Update

    </button>

    <button type="reset"
            class="btn btn-secondary">

        <i class="fa-solid fa-rotate-left"></i>

        Reset

    </button>

    <a href="data_kelas.php"
       class="btn btn-primary">

        <i class="fa-solid fa-arrow-left"></i>

        Kembali

    </a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
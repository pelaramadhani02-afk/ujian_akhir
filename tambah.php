<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

if(isset($_POST['simpan'])){

    $kelas = mysqli_real_escape_string($koneksi,$_POST['nama_kelas']);

    if(empty($kelas)){

        echo "<script>
        alert('Nama kelas tidak boleh kosong!');
        </script>";

    }else{

        $cek=mysqli_query($koneksi,"SELECT * FROM kelas WHERE nama_kelas='$kelas'");

        if(mysqli_num_rows($cek)>0){

            echo "<script>
            alert('Nama kelas sudah ada!');
            </script>";

        }else{

            mysqli_query($koneksi,"INSERT INTO kelas(nama_kelas)
            VALUES('$kelas')");

            echo "<script>
            alert('Data berhasil disimpan');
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

<title>Tambah Data Kelas</title>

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

<div class="col-lg-6">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-primary text-white">

<h3>

<i class="fa-solid fa-plus"></i>

Tambah Data Kelas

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
        placeholder="Contoh : X IPA 1"
        required>

</div>

<div class="mb-3">

    <button type="submit"
            name="simpan"
            class="btn btn-primary">

        <i class="fa-solid fa-floppy-disk"></i>

        Simpan

    </button>

    <a href="data_kelas.php"
       class="btn btn-secondary">

        <i class="fa-solid fa-xmark"></i>

        Batal

    </a>

    <button type="reset"
            class="btn btn-warning">

        <i class="fa-solid fa-rotate-left"></i>

        Reset

    </button>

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
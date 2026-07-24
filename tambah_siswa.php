<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if(isset($_POST['simpan'])){

    $nis = mysqli_real_escape_string($koneksi,$_POST['nis']);
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama_siswa']);
    $jk = mysqli_real_escape_string($koneksi,$_POST['jk']);
    $kelas = mysqli_real_escape_string($koneksi,$_POST['id_kelas']);
    $alamat = mysqli_real_escape_string($koneksi,$_POST['alamat']);
    $nohp = mysqli_real_escape_string($koneksi,$_POST['no_hp']);

    $cek = mysqli_query($koneksi,"SELECT * FROM siswa WHERE nis='$nis'");

    if(mysqli_num_rows($cek)>0){

        echo "<script>
        alert('NIS sudah terdaftar!');
        window.location='tambah_siswa.php';
        </script>";

    }else{

        $simpan = mysqli_query($koneksi,"INSERT INTO siswa
        (nis,nama_siswa,jk,id_kelas,alamat,no_hp)
        VALUES
        ('$nis','$nama','$jk','$kelas','$alamat','$nohp')");

        if($simpan){

            echo "<script>
            alert('Data berhasil disimpan');
            window.location='data_siswa.php';
            </script>";

        }else{

            echo "<script>
            alert('Data gagal disimpan');
            </script>";

        }

    }

}

$kelas = mysqli_query($koneksi,"SELECT * FROM kelas");
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Tambah Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#eef4ff;
}

.card{
    border:none;
    border-radius:20px;
}

.header{
    background:#2563eb;
    color:white;
    padding:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="header">

<h3>

<i class="fa-solid fa-user-plus"></i>

Tambah Data Siswa

</h3>

</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label>NIS</label>

<input
type="text"
name="nis"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Nama Siswa</label>

<input
type="text"
name="nama_siswa"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label>Jenis Kelamin</label>

<select
name="jk"
class="form-control"
required>

<option value="">Pilih</option>

<option value="L">Laki-laki</option>

<option value="P">Perempuan</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Kelas</label>

<select
name="id_kelas"
class="form-control"
required>

<option value="">Pilih Kelas</option>

<?php
while($k=mysqli_fetch_assoc($kelas)){
?>

<option value="<?= $k['id_kelas']; ?>">

<?= $k['nama_kelas']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-12 mb-3">

<label>Alamat</label>

<textarea
name="alamat"
class="form-control"
rows="3"
required></textarea>

</div>

<div class="col-md-12 mb-3">

<label>No HP</label>

<input
type="text"
name="no_hp"
class="form-control"
required>

</div>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

<i class="fa-solid fa-floppy-disk"></i>

Simpan

</button>

<a href="data_siswa.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>

</html>
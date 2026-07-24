<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include "koneksi.php";

// Cek parameter id
if(!isset($_GET['id'])){
    header("Location: data_kelas.php");
    exit();
}

$id = intval($_GET['id']);

// Cek apakah data ada
$cek = mysqli_query($koneksi,"SELECT * FROM kelas WHERE id_kelas='$id'");

if(mysqli_num_rows($cek)==0){

    echo "<script>
    alert('Data tidak ditemukan!');
    window.location='data_kelas.php';
    </script>";

    exit();

}

// Hapus data
$hapus = mysqli_query($koneksi,"DELETE FROM kelas WHERE id_kelas='$id'");

if($hapus){

    echo "<script>
    alert('Data kelas berhasil dihapus.');
    window.location='data_kelas.php';
    </script>";

}else{

    echo "<script>
    alert('Data gagal dihapus!');
    window.location='data_kelas.php';
    </script>";

}
?>
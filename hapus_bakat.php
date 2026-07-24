<?php
include "koneksi.php";

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $hapus = mysqli_query($koneksi,"
    DELETE FROM bakat
    WHERE id_bakat='$id'
    ");

    if($hapus){

        echo "<script>
        alert('Data berhasil dihapus');
        window.location='data_bakat.php';
        </script>";

    }else{

        echo "<script>
        alert('Data gagal dihapus');
        window.location='data_bakat.php';
        </script>";

    }

}else{

    header("Location: data_bakat.php");

}
?>
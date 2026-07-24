<?php
include 'koneksi.php';

// Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    // Hapus data berdasarkan ID
    $hapus = mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas='$id'");

    if ($hapus) {
        echo "<script>
                alert('Data kelas berhasil dihapus.');
                window.location='kelas.php';
              </script>";
    } else {
        echo "<script>
                alert('Data gagal dihapus!');
                window.location='kelas.php';
              </script>";
    }

} else {

    echo "<script>
            alert('ID tidak ditemukan!');
            window.location='kelas.php';
          </script>";

}
?>
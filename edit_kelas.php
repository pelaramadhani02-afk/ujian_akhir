<?php
include 'koneksi.php';

// Ambil ID
$id = $_GET['id'];

// Ambil data kelas
$query = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas='$id'");
$data = mysqli_fetch_assoc($query);

// Jika tombol simpan ditekan
if(isset($_POST['simpan'])){

    $nama_kelas  = $_POST['nama_kelas'];
    $wali_kelas  = $_POST['wali_kelas'];

    mysqli_query($koneksi, "UPDATE kelas SET
        nama_kelas='$nama_kelas',
        wali_kelas='$wali_kelas'
        WHERE id_kelas='$id'
    ");

    echo "
    <script>
        alert('Data berhasil diubah');
        window.location='kelas.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Data Kelas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#eef3ff;
font-family:Poppins,sans-serif;
}

.card{
margin-top:40px;
border:none;
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

.card-header{
background:#4f6df5;
color:white;
font-size:24px;
font-weight:bold;
padding:18px;
border-radius:15px 15px 0 0;
}

.btn-primary{
background:#4f6df5;
border:none;
}

.btn-primary:hover{
background:#3554df;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">

Edit Data Kelas

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Nama Kelas</label>

<input
type="text"
name="nama_kelas"
class="form-control"
value="<?php echo $data['nama_kelas']; ?>"
required>

</div>

<div class="mb-3">

<label>Wali Kelas</label>

<input
type="text"
name="wali_kelas"
class="form-control"
value="<?php echo $data['wali_kelas']; ?>"
required>

</div>

<button type="submit" name="simpan" class="btn btn-primary">

Simpan Perubahan

</button>

<a href="kelas.php" class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

</body>
</html>
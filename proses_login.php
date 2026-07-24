<?php
session_start();
require_once "koneksi.php";

// Pastikan form dikirim menggunakan metode POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit();
}

// Ambil data dari form
$username = trim($_POST['username']);
$password = trim($_POST['password']);

// Cek apakah username dan password diisi
if (empty($username) || empty($password)) {
    echo "<script>
            alert('Username dan Password harus diisi!');
            window.location='login.php';
          </script>";
    exit();
}

// Hindari SQL Injection
$username = mysqli_real_escape_string($koneksi, $username);
$password = mysqli_real_escape_string($koneksi, $password);

// Cari data admin
$query = mysqli_query($koneksi, "
    SELECT * 
    FROM admin
    WHERE username='$username'
      AND password='$password'
");

if (mysqli_num_rows($query) == 1) {

    $data = mysqli_fetch_assoc($query);

    // Simpan Session
    $_SESSION['login'] = true;
    $_SESSION['id_admin'] = $data['id_admin'] ?? '';
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama'] = $data['nama_lengkap'];

    // Pindah ke Dashboard
    header("Location: dashboard.php");
    exit();

} else {

    echo "<script>
            alert('Username atau Password salah!');
            window.location='login.php';
          </script>";
    exit();

}
?>
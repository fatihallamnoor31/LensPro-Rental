<?php
// settingan koneksi ke server database MySQL
$host     = "localhost";
$user     = "root";
$password = "";
$database = "sewa_kamera_db";

// Membuat koneksi menggunakan ekstensi mysqli
$conn = mysqli_connect($host, $user, $password, $database);

// Mengecek apa koneksi berhasil atau gagal
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>

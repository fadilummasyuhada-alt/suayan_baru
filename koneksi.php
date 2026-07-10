<?php
// Konfigurasi database default XAMPP
$host       = "localhost";
$user       = "root";
$password   = "";          // Dibiarkan kosong karena default XAMPP memang tidak pakai password
$database   = "db_suayan"; // Nama database yang baru saja kita buat di phpMyAdmin

// Perintah untuk menghubungkan PHP ke MySQL
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek apakah koneksi berhasil atau gagal
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
} else {
    echo "Koneksi database db_suayan berhasil!";
}
?>
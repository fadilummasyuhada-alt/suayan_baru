<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login'])) {
    exit;
}

// Menangkap data dari form
$judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
$isi_berita = mysqli_real_escape_string($koneksi, $_POST['isi_berita']);
$tanggal    = date('Y-m-d'); // Otomatis mengambil tanggal hari ini dari server

// Mengatur File Upload Gambar
$nama_file  = $_FILES['gambar_berita']['name'];
$tmp_file   = $_FILES['gambar_berita']['tmp_name'];
$ukuran     = $_FILES['gambar_berita']['size'];

// Membuat nama file baru yang unik (agar tidak bentrok jika namanya sama)
$ext        = pathinfo($nama_file, PATHINFO_EXTENSION);
$nama_baru  = 'berita_' . time() . '.' . $ext;
$path       = "img/" . $nama_baru;

// Cek ukuran file (Maksimal 3MB)
if ($ukuran > 3000000) {
    echo "<script>alert('Ukuran foto terlalu besar! Maksimal 3MB.'); window.location='tambah_berita.php';</script>";
    exit;
}

// Pindahkan file foto dari memori sementara ke folder img
if (move_uploaded_file($tmp_file, $path)) {
    // Jika berhasil upload, masukkan data ke tabel berita
    $query = "INSERT INTO berita (judul, isi_berita, gambar_berita, tanggal_publikasi) 
              VALUES ('$judul', '$isi_berita', '$nama_baru', '$tanggal')";
    
    $eksekusi = mysqli_query($koneksi, $query);

    if ($eksekusi) {
        echo "<script>alert('Berita berhasil dipublikasikan!'); window.location='admin_berita.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan ke database!'); window.location='tambah_berita.php';</script>";
    }
} else {
    echo "<script>alert('Gagal mengupload gambar!'); window.location='tambah_berita.php';</script>";
}
?>
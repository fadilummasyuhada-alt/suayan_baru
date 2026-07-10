<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || !isset($_GET['id'])) {
    header("Location: admin_berita.php");
    exit;
}

$id_berita = $_GET['id'];

// 1. Cari nama file gambar berita di database
$query_gambar = mysqli_query($koneksi, "SELECT gambar_berita FROM berita WHERE id_berita = '$id_berita'");
$data = mysqli_fetch_array($query_gambar);
$foto_lama = $data['gambar_berita'];

// 2. Hapus file fisik foto dari folder img (Kecuali kalau fotonya foto default)
if ($foto_lama != 'default_berita.jpg' && file_exists("img/" . $foto_lama)) {
    unlink("img/" . $foto_lama);
}

// 3. Hapus data teks dari database
$hapus = mysqli_query($koneksi, "DELETE FROM berita WHERE id_berita = '$id_berita'");

if ($hapus) {
    echo "<script>alert('Berita dan fotonya berhasil dihapus total!'); window.location='admin_berita.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus berita!'); window.location='admin_berita.php';</script>";
}
?>
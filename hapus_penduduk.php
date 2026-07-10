<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['status_login']) || !isset($_GET['id'])) {
    header("Location: admin_warga.php");
    exit;
}

$id_rumah = $_GET['id'];

// 1. Cari nama file foto rumah
$query_gambar = mysqli_query($koneksi, "SELECT gambar_rumah FROM rumah WHERE id_rumah = '$id_rumah'");
$data = mysqli_fetch_array($query_gambar);
$foto_lama = $data['gambar_rumah'];

// 2. Hapus file fisik foto rumah
if ($foto_lama != 'default.jpg' && file_exists("img/" . $foto_lama)) {
    unlink("img/" . $foto_lama);
}

// 3. Eksekusi Penghapusan Database (Warga Dihapus Dulu, Baru Rumah)
mysqli_query($koneksi, "DELETE FROM warga WHERE id_rumah = '$id_rumah'");
$hapus_rumah = mysqli_query($koneksi, "DELETE FROM rumah WHERE id_rumah = '$id_rumah'");

if ($hapus_rumah) {
    echo "<script>alert('Data rumah beserta seluruh anggota keluarganya berhasil dihapus!'); window.location='admin_warga.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data penduduk!'); window.location='admin_warga.php';</script>";
}
?>
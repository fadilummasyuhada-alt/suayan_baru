<?php
session_start();

// Proteksi agar hanya admin yang bisa memvalidasi
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    echo "<script>alert('Akses ilegal!'); window.location = 'login.php';</script>";
    exit;
}

include 'koneksi.php';

// Tangkap ID rumah dan Aksi (setujui/tolak) dari URL
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id_rumah = $_GET['id'];
    $aksi = $_GET['aksi'];

    // Cek aksi apa yang dipilih admin
    if ($aksi == 'setujui') {
        // Query DML UPDATE untuk mengubah status menjadi Disetujui
        $query = "UPDATE rumah SET status_validasi = 'Disetujui' WHERE id_rumah = '$id_rumah'";
        $pesan = "Berhasil! Data rumah tersebut telah disetujui dan kini tampil di halaman publik.";
        
    } elseif ($aksi == 'tolak') {
        // Query DML UPDATE untuk mengubah status menjadi Ditolak
        $query = "UPDATE rumah SET status_validasi = 'Ditolak' WHERE id_rumah = '$id_rumah'";
        $pesan = "Data rumah tersebut telah ditolak.";
    }

    // Jalankan query-nya
    $eksekusi = mysqli_query($koneksi, $query);

    // Cek apakah query berhasil
    if ($eksekusi) {
        echo "<script>
                alert('$pesan');
                window.location = 'dashboard_admin.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal memproses validasi: " . mysqli_error($koneksi) . "');
                window.location = 'dashboard_admin.php';
              </script>";
    }
} else {
    // Jika tidak ada ID atau Aksi di URL, kembalikan ke dashboard
    header("Location: dashboard_admin.php");
}
?>
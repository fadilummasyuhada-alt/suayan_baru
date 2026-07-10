<?php
session_start();
// Proteksi halaman admin
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    echo "<script>alert('Akses Ditolak!'); window.location = 'login.php';</script>";
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR ADMIN -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard_admin.php">Admin Panel Suayan</a>
            <div class="d-flex align-items-center">
                <a href="dashboard_admin.php" class="btn btn-outline-light btn-sm me-3">Kembali ke Dashboard</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Kelola Berita Desa</h3>
                <p class="text-muted">Manajemen publikasi berita dan informasi Nagari Suayan.</p>
            </div>
            <a href="tambah_berita.php" class="btn btn-primary">+ Tulis Berita Baru</a>
        </div>

        <!-- TABEL BERITA -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Judul Berita</th>
                                <th>Tanggal Publikasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC");
                            
                            if(mysqli_num_rows($query) > 0) {
                                while($data = mysqli_fetch_array($query)) {
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="text-center">
                                        <img src="img/<?php echo $data['gambar_berita']; ?>" alt="Foto" style="width: 80px; height: 60px; object-fit: cover;" class="rounded border">
                                    </td>
                                    <td class="fw-semibold"><?php echo $data['judul']; ?></td>
                                    <td class="text-center"><?php echo date('d-m-Y', strtotime($data['tanggal_publikasi'])); ?></td>
                                    <td class="text-center">
                                        <!-- Tombol hapus sementara dibuat alert saja, bisa dikembangkan nanti -->
                                        <a href="hapus_berita.php?id=<?php echo $data['id_berita']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus berita ini secara permanen?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Belum ada berita yang dipublikasikan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
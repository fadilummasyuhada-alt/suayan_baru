<?php
session_start();
if (!isset($_SESSION['status_login'])) { exit; }
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Penduduk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="dashboard_admin.php">Admin Panel Suayan</a>
            <div class="d-flex align-items-center">
                <a href="dashboard_admin.php" class="btn btn-outline-light btn-sm me-3">Kembali ke Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <h3 class="fw-bold mb-4">Database Penduduk Valid</h3>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-success text-center">
                            <tr>
                                <th>No</th>
                                <th>No. Rumah</th>
                                <th>Foto Rumah</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Hanya memanggil data yang sudah Disetujui
                            $query = mysqli_query($koneksi, "SELECT * FROM rumah WHERE status_validasi = 'Disetujui' ORDER BY id_rumah DESC");
                            
                            if(mysqli_num_rows($query) > 0) {
                                while($data = mysqli_fetch_array($query)) {
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="fw-semibold text-center"><?php echo $data['no_rumah']; ?></td>
                                    <td class="text-center">
                                        <img src="img/<?php echo $data['gambar_rumah']; ?>" alt="Foto" style="width: 80px; height: 60px; object-fit: cover;" class="rounded border">
                                    </td>
                                    <td class="text-center"><span class="badge bg-success">Disetujui</span></td>
                                    <td class="text-center">
                                        <a href="detail_rumah.php?id=<?php echo $data['id_rumah']; ?>" class="btn btn-outline-primary btn-sm me-1" target="_blank">Lihat Detail</a>
                                        <a href="hapus_penduduk.php?id=<?php echo $data['id_rumah']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('PERINGATAN: Menghapus rumah ini juga akan menghapus seluruh data anggota keluarganya. Lanjutkan?');">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Belum ada data penduduk yang valid.</td></tr>";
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
<?php
session_start();

if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    echo "<script>alert('Akses Ditolak!'); window.location = 'login.php';</script>";
    exit;
}

include 'koneksi.php';

// Menghitung Data untuk Kartu Statistik
$query_pending = mysqli_query($koneksi, "SELECT id_rumah FROM rumah WHERE status_validasi = 'Pending'");
$jml_pending = mysqli_num_rows($query_pending);

$query_rumah_acc = mysqli_query($koneksi, "SELECT id_rumah FROM rumah WHERE status_validasi = 'Disetujui'");
$jml_rumah_acc = mysqli_num_rows($query_rumah_acc);

// Menghitung total warga HANYA dari rumah yang sudah disetujui (Menggunakan JOIN SQL)
$query_warga = mysqli_query($koneksi, "SELECT w.nik FROM warga w JOIN rumah r ON w.id_rumah = r.id_rumah WHERE r.status_validasi = 'Disetujui'");
$jml_warga = mysqli_num_rows($query_warga);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">Admin Panel Suayan</a>
            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3">
                    Halo, <?php echo $_SESSION['nama_admin']; ?>!
                </span>
                
                <a href="admin_warga.php" class="btn btn-outline-warning btn-sm me-2">Kelola Penduduk</a>
                
                <a href="admin_berita.php" class="btn btn-outline-info btn-sm me-3">Kelola Berita Desa</a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        
        <div class="row mb-3">
            <div class="col-md-12">
                <h3 class="fw-bold"> Data Kependudukan suayan</h3>
                <p class="text-muted">Ringkasan statistik data warga Nagari Suayan saat ini.</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card bg-primary text-white shadow-sm h-100 border-0">
                    <div class="card-body py-4">
                        <h6 class="card-title text-uppercase fw-semibold" style="letter-spacing: 1px;">Total Rumah Terdaftar</h6>
                        <h2 class="display-4 fw-bold mb-0"><?php echo $jml_rumah_acc; ?></h2>
                        <small>Rumah dengan status Disetujui</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-3">
                <div class="card bg-success text-white shadow-sm h-100 border-0">
                    <div class="card-body py-4">
                        <h6 class="card-title text-uppercase fw-semibold" style="letter-spacing: 1px;">Total Penduduk</h6>
                        <h2 class="display-4 fw-bold mb-0"><?php echo $jml_warga; ?></h2>
                        <small>Warga yang datanya telah divalidasi</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card bg-warning text-dark shadow-sm h-100 border-0">
                    <div class="card-body py-4">
                        <h6 class="card-title text-uppercase fw-semibold" style="letter-spacing: 1px;">Antrean Validasi</h6>
                        <h2 class="display-4 fw-bold mb-0"><?php echo $jml_pending; ?></h2>
                        <small>Menunggu persetujuan Admin</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 text-danger fw-bold">Tindakan Diperlukan: Validasi Pendaftaran Baru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>No. Rumah</th>
                                <th>Foto Rumah</th>
                                <th>Status</th>
                                <th>Aksi Persetujuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                            $no = 1;
                            $query = mysqli_query($koneksi, "SELECT * FROM rumah WHERE status_validasi = 'Pending' ORDER BY id_rumah ASC");
                            
                            if(mysqli_num_rows($query) > 0) {
                                while($data = mysqli_fetch_array($query)) {
                            ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="fw-semibold text-center"><?php echo $data['no_rumah']; ?></td>
                                    <td class="text-center">
                                        <img src="img/<?php echo $data['gambar_rumah']; ?>" alt="Foto Rumah" style="width: 80px; height: 60px; object-fit: cover;" class="rounded border">
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark px-3 py-2"><?php echo $data['status_validasi']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="proses_validasi.php?id=<?php echo $data['id_rumah']; ?>&aksi=setujui" class="btn btn-success btn-sm me-1 px-3">✔ Setujui</a>
                                        <a href="proses_validasi.php?id=<?php echo $data['id_rumah']; ?>&aksi=tolak" class="btn btn-danger btn-sm px-3" onclick="return confirm('Yakin ingin menolak data ini?');">✖ Tolak</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted py-5'>Tidak ada antrean pendaftaran warga baru saat ini.</td></tr>";
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
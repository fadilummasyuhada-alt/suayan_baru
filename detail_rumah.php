<?php
include 'koneksi.php';

// 1. Cek apakah ada ID yang dikirim melalui URL
if (!isset($_GET['id'])) {
    echo "<script>alert('ID Rumah tidak ditemukan!'); window.location='data_warga.php';</script>";
    exit;
}

$id_rumah = $_GET['id'];

// 2. Ambil data fisik rumah tersebut (pastikan statusnya sudah disetujui)
$query_rumah = mysqli_query($koneksi, "SELECT * FROM rumah WHERE id_rumah = '$id_rumah' AND status_validasi = 'Disetujui'");

// Jika datanya tidak ada atau belum disetujui, kembalikan pengunjung
if (mysqli_num_rows($query_rumah) == 0) {
    echo "<script>alert('Data rumah tidak ditemukan atau belum disetujui!'); window.location='data_warga.php';</script>";
    exit;
}

$data_rumah = mysqli_fetch_array($query_rumah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota Keluarga - Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-success mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="data_warga.php">← Kembali ke Daftar Rumah</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        
        <div class="card shadow-sm mb-4 border-0">
            <div class="row g-0">
                <div class="col-md-3">
                    <img src="img/<?php echo $data_rumah['gambar_rumah']; ?>" class="img-fluid rounded-start" alt="Foto Rumah" style="height: 100%; min-height: 200px; object-fit: cover;">
                </div>
                <div class="col-md-9">
                    <div class="card-body d-flex flex-column justify-content-center h-100">
                        <h2 class="card-title fw-bold text-success mb-3">Rumah No. <?php echo $data_rumah['no_rumah']; ?></h2>
                        <p class="card-text text-muted mb-0">Data ini telah diverifikasi dan divalidasi oleh Perangkat Desa Nagari Suayan.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white py-3">
                <h5 class="mb-0">Daftar Anggota Keluarga</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>NIK</th>
                                <th>Nama Lengkap</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th>Agama</th>
                                <th>Status Hubungan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // 3. Ambil data warga berdasarkan id_rumah
                            // Menggunakan ORDER BY FIELD agar urutannya selalu Kepala Keluarga dulu, baru Istri, Anak, dst.
                            $query_warga = mysqli_query($koneksi, "
                                SELECT * FROM warga 
                                WHERE id_rumah = '$id_rumah' 
                                ORDER BY FIELD(status_hubungan, 'Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya')
                            ");
                            
                            while ($warga = mysqli_fetch_array($query_warga)) {
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td class="fw-semibold"><?php echo $warga['nik']; ?></td>
                                <td><?php echo $warga['nama']; ?></td>
                                <td>
                                    <?php 
                                        $tgl_indo = date('d-m-Y', strtotime($warga['tanggal_lahir']));
                                        echo $warga['tempat_lahir'] . ", " . $tgl_indo; 
                                    ?>
                                </td>
                                <td><?php echo $warga['agama']; ?></td>
                                <td class="text-center">
                                    <?php
                                    // Beri warna khusus (badge biru) untuk Kepala Keluarga agar menonjol
                                    if ($warga['status_hubungan'] == 'Kepala Keluarga') {
                                        echo "<span class='badge bg-primary px-3 py-2'>Kepala Keluarga</span>";
                                    } else {
                                        echo "<span class='badge bg-secondary px-3 py-2'>" . $warga['status_hubungan'] . "</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
// Jangan lupa hubungkan dengan database
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rumah Warga - Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-success mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">← Kembali ke Beranda</a>
            <span class="navbar-text text-white">Portal Data Kependudukan</span>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold">Data Rumah Warga</h2>
                <p class="text-muted">Menampilkan data kependudukan yang telah tervalidasi.</p>
            </div>
            <a href="tambah_data.php" class="btn btn-primary">+ Daftarkan Data Baru</a>
        </div>

        <div class="row">
            
            <?php
            // 1. Ambil HANYA data rumah yang sudah "Disetujui"
            $query_rumah = mysqli_query($koneksi, "SELECT * FROM rumah WHERE status_validasi = 'Disetujui' ORDER BY id_rumah DESC");
            
            // Cek apakah ada data rumah yang disetujui
            if(mysqli_num_rows($query_rumah) > 0) {
                
                // 2. Lakukan perulangan untuk mencetak kartu rumah
                while($rumah = mysqli_fetch_array($query_rumah)) {
                    $id = $rumah['id_rumah'];
                    
                    // 3. Ambil nama Kepala Keluarga dari tabel warga untuk rumah ini
                    $query_kk = mysqli_query($koneksi, "SELECT nama FROM warga WHERE id_rumah = '$id' AND status_hubungan = 'Kepala Keluarga' LIMIT 1");
                    $data_kk = mysqli_fetch_array($query_kk);
                    
                    // Jika data KK ada, tampilkan namanya. Jika tidak, beri teks alternatif.
                    $nama_kk = isset($data_kk['nama']) ? $data_kk['nama'] : 'Belum Ada Data KK';
            ?>
            
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="img/<?php echo $rumah['gambar_rumah']; ?>" class="card-img-top" alt="Gambar Rumah" style="height: 160px; object-fit: cover; background-color: #e9ecef;">
                        <div class="card-body text-center p-3">
                            <h5 class="card-title fw-bold text-success">Rumah No. <?php echo $rumah['no_rumah']; ?></h5>
                            <small class="text-muted">Kepala Keluarga:</small><br>
                            <span class="fw-semibold">Bpk/Ibu <?php echo $nama_kk; ?></span>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 p-3 pt-0">
                            <a href="detail_rumah.php?id=<?php echo $id; ?>" class="btn btn-outline-success btn-sm w-100">Lihat Detail Anggota</a>
                        </div>
                    </div>
                </div>

            <?php 
                } // Akhir perulangan while
            } else {
                // Jika belum ada data sama sekali
                echo "
                <div class='col-12 text-center py-5'>
                    <h5 class='text-muted'>Belum ada data rumah yang divalidasi.</h5>
                </div>";
            }
            ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
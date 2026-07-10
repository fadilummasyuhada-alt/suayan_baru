<?php
// Hubungkan dengan database
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Desa - Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-success shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">← Kembali ke Beranda</a>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <h2 class="fw-bold text-success mb-4">Berita & Informasi Terkini</h2>
        
        <div class="row">
            <?php
            // Mengambil data dari tabel berita, diurutkan dari yang terbaru (DESC)
            $query_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC");
            
            // Mengecek apakah sudah ada berita di database
            if(mysqli_num_rows($query_berita) > 0) {
                while($berita = mysqli_fetch_array($query_berita)) {
            ?>
                <!-- Blok Kartu Berita -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <!-- Area Gambar -->
                        <img src="img/<?php echo $berita['gambar_berita']; ?>" class="card-img-top" alt="Gambar Berita" style="height: 200px; object-fit: cover; background-color: #e9ecef;">
                        
                        <div class="card-body d-flex flex-column">
                            <small class="text-muted mb-2">
                                📅 <?php echo date('d M Y', strtotime($berita['tanggal_publikasi'])); ?>
                            </small>
                            <h5 class="card-title fw-bold"><?php echo $berita['judul']; ?></h5>
                            <!-- text-truncate akan memotong teks yang terlalu panjang menjadi titik-titik (...) -->
                            <p class="card-text text-truncate"><?php echo $berita['isi_berita']; ?></p>
                            
                            <!-- Tombol ini nanti akan diarahkan ke detail berita -->
                            <a href="#" class="btn btn-outline-success btn-sm mt-auto">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php
                } // Akhir perulangan while
            } else {
                // Tampilan jika tabel berita masih kosong
                echo "
                <div class='col-12 text-center py-5'>
                    <div class='p-5 bg-white shadow-sm rounded-3'>
                        <h4 class='text-muted fw-bold'>Belum Ada Berita</h4>
                        <p class='text-secondary mb-0'>Informasi dan berita terbaru seputar Nagari Suayan akan segera dipublikasikan di sini.</p>
                    </div>
                </div>";
            }
            ?>
        </div>
    </div>

</body>
</html>
<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Desa - Suayan</title>
    <!-- Ganti CSS ke versi Bootswatch -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        /* Mencegah konten tertutup navbar yang melayang (fixed-top) */
        body { padding-top: 100px; }
    </style>
</head>
<body class="bg-light">

    <!-- Memanggil Navbar Baru -->
    <?php include 'navbar.php'; ?>

    <div class="container my-4 mb-5">
        <h2 class="fw-bold text-primary mb-4">Berita & Informasi Terkini</h2>
        
        <div class="row g-4">
            <?php
            $query_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC");
            
            if(mysqli_num_rows($query_berita) > 0) {
                while($berita = mysqli_fetch_array($query_berita)) {
            ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="img/<?php echo $berita['gambar_berita']; ?>" class="card-img-top" alt="Gambar Berita" style="height: 200px; object-fit: cover; background-color: #e9ecef;">
                        
                        <div class="card-body d-flex flex-column">
                            <small class="text-muted mb-2">
                                📅 <?php echo date('d M Y', strtotime($berita['tanggal_publikasi'])); ?>
                            </small>
                            <h5 class="card-title fw-bold"><?php echo $berita['judul']; ?></h5>
                            <p class="card-text text-truncate"><?php echo $berita['isi_berita']; ?></p>
                            <a href="#" class="btn btn-outline-primary btn-sm mt-auto">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<div class='col-12 text-center text-muted py-5'>Belum Ada Berita.</div>";
            }
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
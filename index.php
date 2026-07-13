<?php
// Wajib memanggil koneksi database agar bisa menampilkan berita desa di halaman utama
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Nagari Suayan</title>
    <!-- Memanggil CSS Bootswatch Pulse dari folder css -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        .bg-hero {
            background-image: url('img/bg_suayan.jpeg'); 
            background-size: cover;
            background-position: center 70%;
            background-repeat: no-repeat;
            box-shadow: inset 0 0 0 2000px rgba(0, 0, 0, 0.6);
            
            /* Tetap 100vh agar foto memenuhi layar penuh saat pertama kali dibuka */
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-primary fixed-top shadow-sm py-3" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 ms-2" href="index.php">Nagari Suayan</a>
            
            <!-- Menu Kiri -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-row">
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold" href="index.php">Home</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold" href="profil.php">About</a>
                </li>
            </ul>

            <!-- AREA KANAN: Search, Login, dan Garis Tiga -->
            <div class="d-flex align-items-center">
                
                <!-- 1. Form Pencarian Global (Diarahkan ke pencarian.php) -->
                <form class="d-flex me-3" action="pencarian.php" method="GET">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input class="form-control border-light text-white bg-transparent" type="search" placeholder="Cari informasi..." name="kata_kunci" aria-label="Search">
                        <button class="btn btn-outline-light" type="submit" aria-label="Cari">
                            <!-- Ikon Kaca Pembesar (SVG) -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- 2. Tombol Login -->
                <a class="btn btn-warning btn-sm fw-bold me-3 px-3" href="login.php">Login Admin</a>
                
                <!-- 3. Tombol Garis Tiga -->
                <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="font-size: 0.85rem;">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- Kotak Menu Dropdown Melayang -->
            <div class="collapse navbar-collapse position-absolute" style="top: 75px; right: 15px; width: 250px;" id="navbarNav">
                <ul class="navbar-nav w-100 text-end bg-primary p-3 rounded shadow-lg">
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link fw-semibold" href="data_warga.php">Data Penduduk</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link fw-semibold" href="tambah_data.php">Pendaftaran Warga</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link fw-semibold" href="berita.php">Berita Desa</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link fw-semibold" href="program_kerja.php">Program Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="profil.php">Profil Nagari</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HEADER (BAGIAN FOTO) -->
    <header class="bg-hero text-white text-center w-100">
        <div class="container px-4"> 
            <h1 class="fw-bold display-4 mb-3">Selamat Datang di Website Resmi Nagari Suayan</h1>
            <p class="lead fs-4">Kec. Akabiluru, Kab. Lima Puluh Kota, Provinsi Sumatera Barat</p>
        </div>
    </header>

    <!-- SECTION 1: PROGRAM KERJA -->
    <section class="py-5 bg-white">
        <div class="container my-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Program Kerja Utama</h2>
                <p class="text-muted">Fokus pembangunan dan pemberdayaan masyarakat Nagari Suayan</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm border-top border-primary border-4">
                        <div class="card-body text-center mt-3">
                            <h5 class="fw-bold">Pembangunan Infrastruktur</h5>
                            <p class="text-muted">Perbaikan akses jalan nagari dan peningkatan fasilitas saluran irigasi untuk persawahan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm border-top border-primary border-4">
                        <div class="card-body text-center mt-3">
                            <h5 class="fw-bold">Pemberdayaan UMKM</h5>
                            <p class="text-muted">Pelatihan keterampilan dan pendampingan modal bagi warga penggiat usaha mikro dan menengah.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm border-top border-primary border-4">
                        <div class="card-body text-center mt-3">
                            <h5 class="fw-bold">Digitalisasi Layanan</h5>
                            <p class="text-muted">Penerapan sistem informasi manajemen desa yang terpadu, cepat, dan transparan.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="program_kerja.php" class="btn btn-outline-primary px-4 py-2">Lihat Seluruh Program</a>
            </div>
        </div>
    </section>

    <!-- SECTION 2: BERITA DESA -->
    <section class="py-5 bg-light">
        <div class="container my-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary">Kabar Nagari Suayan</h2>
                <p class="text-muted">Informasi dan berita terbaru seputar kegiatan desa</p>
            </div>
            
            <div class="row g-4">
                <?php
                // Mengambil 3 berita terbaru dari database untuk ditampilkan di halaman depan
                $query_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY id_berita DESC LIMIT 3");
                
                if(mysqli_num_rows($query_berita) > 0) {
                    while($berita = mysqli_fetch_array($query_berita)) {
                ?>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="img/<?php echo $berita['gambar_berita']; ?>" class="card-img-top" alt="Berita" style="height: 220px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <small class="text-muted mb-2">
                                    📅 <?php echo date('d M Y', strtotime($berita['tanggal_publikasi'])); ?>
                                </small>
                                <h5 class="card-title fw-bold"><?php echo $berita['judul']; ?></h5>
                                <p class="card-text text-truncate"><?php echo $berita['isi_berita']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    echo "<div class='col-12 text-center text-muted'>Belum ada publikasi berita terbaru saat ini.</div>";
                }
                ?>
            </div>

            <div class="text-center mt-5">
                <a href="berita.php" class="btn btn-primary px-4 py-2">Lihat Semua Berita</a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> Website Resmi Nagari Suayan. All rights reserved.</p>
        </div>
    </footer>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
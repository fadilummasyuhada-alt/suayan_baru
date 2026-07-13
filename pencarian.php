<?php
// Panggil koneksi database
include 'koneksi.php';

// Tangkap kata kunci dari URL (metode GET)
$kata_kunci = isset($_GET['kata_kunci']) ? $_GET['kata_kunci'] : '';
// Amankan kata kunci untuk mencegah SQL Injection
$kata_kunci_db = mysqli_real_escape_string($koneksi, $kata_kunci);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - Nagari Suayan</title>
    <!-- Memanggil CSS Bootswatch Pulse -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <style>
        /* Memberikan jarak agar konten tidak tertutup oleh navbar fixed-top */
        body { padding-top: 100px; }
    </style>
</head>
<body class="bg-light">

    <!-- NAVBAR (Sama persis dengan index.php) -->
    <nav class="navbar navbar-dark bg-primary fixed-top shadow-sm py-3" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 ms-2" href="index.php">Nagari Suayan</a>
            
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-row">
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold" href="index.php">Home</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold" href="profil.php">About</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <!-- Form Pencarian -->
                <form class="d-flex me-3" action="pencarian.php" method="GET">
                    <div class="input-group input-group-sm" style="width: 200px;">
                        <input class="form-control border-light text-white bg-transparent" type="search" placeholder="Cari informasi..." name="kata_kunci" value="<?php echo htmlspecialchars($kata_kunci); ?>" aria-label="Search">
                        <button class="btn btn-outline-light" type="submit" aria-label="Cari">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <a class="btn btn-warning btn-sm fw-bold me-3 px-3" href="login.php">Login Admin</a>
                
                <button class="navbar-toggler border-0 p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="font-size: 0.85rem;">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse position-absolute" style="top: 75px; right: 15px; width: 250px;" id="navbarNav">
                <ul class="navbar-nav w-100 text-end bg-primary p-3 rounded shadow-lg">
                    <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="data_warga.php">Data Penduduk</a></li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="tambah_data.php">Pendaftaran Warga</a></li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="berita.php">Berita Desa</a></li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2"><a class="nav-link fw-semibold" href="program_kerja.php">Program Kerja</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold" href="profil.php">Profil Nagari</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- KONTEN HASIL PENCARIAN -->
    <div class="container my-4 mb-5">
        <h3 class="fw-bold mb-4">Hasil Pencarian untuk: <span class="text-primary">"<?php echo htmlspecialchars($kata_kunci); ?>"</span></h3>

        <!-- 1. PENCARIAN FITUR / HALAMAN STATIS -->
        <h5 class="fw-bold border-bottom pb-2">Informasi & Halaman</h5>
        <div class="list-group shadow-sm mb-5">
            <?php
            // Mendaftarkan halaman statis agar bisa ikut dicari
            // Mendaftarkan halaman statis agar bisa ikut dicari
            $halaman_statis = [
                ['judul' => 'Profil Nagari', 'link' => 'profil.php', 'deskripsi' => 'Sejarah, visi-misi, dan struktur organisasi Nagari Suayan.'],
                ['judul' => 'Program Kerja', 'link' => 'program_kerja.php', 'deskripsi' => 'Fokus pembangunan infrastruktur, UMKM, dan layanan pemerintahan.'],
                ['judul' => 'Pendaftaran Warga', 'link' => 'tambah_data.php', 'deskripsi' => 'Halaman pendaftaran dan validasi data rumah serta warga baru.'],
                ['judul' => 'Data Penduduk', 'link' => 'data_warga.php', 'deskripsi' => 'Database publik berisi daftar rumah dan warga Nagari Suayan.'],
                // TAMBAHKAN BARIS INI:
                ['judul' => 'Berita Desa', 'link' => 'berita.php', 'deskripsi' => 'Kumpulan informasi dan kabar terbaru dari pemerintahan Nagari Suayan.']
            ];
            
            $ada_halaman = false;

            if ($kata_kunci != '') {
                $kunci_lower = strtolower($kata_kunci);
                foreach ($halaman_statis as $halaman) {
                    // Cek apakah kata kunci ada di judul atau deskripsi halaman
                    if (strpos(strtolower($halaman['judul']), $kunci_lower) !== false || strpos(strtolower($halaman['deskripsi']), $kunci_lower) !== false) {
                        $ada_halaman = true;
                        echo "<a href='{$halaman['link']}' class='list-group-item list-group-item-action'>
                                <h6 class='fw-bold text-primary mb-1'>{$halaman['judul']}</h6>
                                <small class='text-muted'>{$halaman['deskripsi']}</small>
                              </a>";
                    }
                }
            }

            if (!$ada_halaman && $kata_kunci != '') {
                echo "<div class='list-group-item bg-light text-muted'>Tidak ditemukan halaman atau fitur yang cocok.</div>";
            } elseif ($kata_kunci == '') {
                echo "<div class='list-group-item bg-light text-muted'>Ketikkan sesuatu untuk mencari fitur.</div>";
            }
            ?>
        </div>

        <!-- 2. PENCARIAN BERITA DESA (DATABASE) -->
        <h5 class="fw-bold border-bottom pb-2">Berita Desa</h5>
        <div class="row g-4 mt-1">
            <?php
            if ($kata_kunci != '') {
                // Mencari berita berdasarkan Judul ATAU Isi Berita
                $query_berita = mysqli_query($koneksi, "SELECT * FROM berita WHERE judul LIKE '%$kata_kunci_db%' OR isi_berita LIKE '%$kata_kunci_db%' ORDER BY id_berita DESC");
                
                if (mysqli_num_rows($query_berita) > 0) {
                    while ($berita = mysqli_fetch_array($query_berita)) {
            ?>
                        <div class="col-md-4">
                            <div class="card h-100 border-0 shadow-sm">
                                <img src="img/<?php echo $berita['gambar_berita']; ?>" class="card-img-top" alt="Berita" style="height: 200px; object-fit: cover;">
                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted mb-2">📅 <?php echo date('d M Y', strtotime($berita['tanggal_publikasi'])); ?></small>
                                    <h5 class="card-title fw-bold"><?php echo $berita['judul']; ?></h5>
                                    <p class="card-text text-truncate"><?php echo $berita['isi_berita']; ?></p>
                                    <a href="#" class="btn btn-outline-primary btn-sm mt-auto">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </div>
            <?php
                    }
                } else {
                    echo "<div class='col-12'><div class='alert alert-light border text-muted'>Tidak ditemukan berita terkait '$kata_kunci'.</div></div>";
                }
            } else {
                echo "<div class='col-12'><div class='alert alert-light border text-muted'>Ketikkan sesuatu untuk mencari berita.</div></div>";
            }
            ?>
        </div>
    </div>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
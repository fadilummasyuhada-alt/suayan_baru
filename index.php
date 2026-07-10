<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        .bg-hero {
            /* Arahkan ke folder img dan nama file gambar kamu */
            background-image: url('img/bg_suayan.jpeg'); 
            
            /* Pengaturan agar gambar pas, tidak terpotong atau mengulang */
            background-size: cover;
            background-position: center 70%;
            background-repeat: no-repeat;
            
            /* Memberi efek gelap (overlay) agar teks putih tetap terbaca jelas */
            box-shadow: inset 0 0 0 2000px rgba(0, 0, 0, 0.6);
            
            /* Tambahan agar gambar memenuhi tinggi layar dengan sempurna */
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-success fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">Nagari Suayan</a>
            
            <div class="d-flex align-items-center">
                <a class="btn btn-warning fw-bold me-3 px-3" href="login.php">Login Admin</a>
                
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- PERUBAHAN DI SINI: Ditambahkan position-absolute dan pengaturan posisi -->
            <div class="collapse navbar-collapse position-absolute" style="top: 75px; right: 15px; width: 250px;" id="navbarNav">
                <ul class="navbar-nav w-100 text-end bg-success p-3 rounded shadow-lg">
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link text-white fw-semibold" href="data_warga.php">Data Penduduk</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link text-white fw-semibold" href="tambah_data.php">Pendaftaran Warga</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link text-white fw-semibold" href="berita.php">Berita Desa</a>
                    </li>
                    <li class="nav-item border-bottom border-light mb-2 pb-2">
                        <a class="nav-link text-white fw-semibold" href="program_kerja.php">Program Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="profil.php">Profil Nagari</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="bg-hero text-white text-center w-100">
        <div class="container px-4"> 
            <h1 class="fw-bold display-4 mb-3">Selamat Datang di Website Resmi Nagari Suayan</h1>
            <p class="lead fs-4">Kec. Akabiluru, Kab. Lima Puluh Kota, Provinsi Sumatera Barat</p>
        </div>
    </header>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
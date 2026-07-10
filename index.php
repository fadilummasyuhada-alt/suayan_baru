<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Nagari Suayan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        .bg-hero {
            /* Arahkan ke folder img dan nama file gambar kamu */
            background-image: url('img/bg_suayan.jpeg'); 
            
            /* Pengaturan agar gambar pas, tidak terpotong atau mengulang */
            background-size: cover;
            background-position: center 70%;
            background-repeat: no-repeat;
            
            /* Opsional: Memberi efek gelap (overlay) agar teks putih tetap terbaca jelas */
            box-shadow: inset 0 0 0 2000px rgba(0, 0, 0, 0.6);
        }
    </style>
</head>
    </head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="#">Nagari Suayan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Berita Desa</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil Nagari</a></li>
                    <li class="nav-item"><a class="btn btn-warning ms-3" href="login.php">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="bg-hero text-white text-center py-5">
        <div class="container py-5"> <h1 class="fw-bold">Selamat Datang di Website Resmi Nagari Suayan</h1>
            <p class="lead">Kec. Akabiluru, Kab. Lima Puluh Kota, Provinsi Sumatera Barat</p>
        </div>
    </header>

    <div class="container mt-4">
        <div class="row">
            
            <div class="col-md-8">
                <div class="row">
                    
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 text-center shadow-sm h-100">
                            <h4 class="text-success fw-bold mb-3">Data Penduduk</h4>
                            <p class="text-muted mb-4" style="font-size: 0.95rem;">Akses informasi data rumah dan kependudukan Nagari Suayan yang telah divalidasi.</p>
                            <a href="data_warga.php" class="btn btn-success mt-auto w-100">Lihat Data Warga</a>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 text-center shadow-sm h-100">
                            <h4 class="text-primary fw-bold mb-3">Pendaftaran Warga</h4>
                            <p class="text-muted mb-4" style="font-size: 0.95rem;">Daftarkan data rumah dan seluruh anggota keluarga Anda ke dalam sistem.</p>
                            <a href="tambah_data.php" class="btn btn-primary mt-auto w-100">Daftarkan Data</a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-3 mb-4 shadow-sm">
                    <h5 class="fw-bold mb-3">Menu Kategori</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">- <a href="#" class="text-decoration-none text-dark">Berita Desa</a></li>
                        <li>- <a href="#" class="text-decoration-none text-dark">Program Kerja</a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
if (!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tulis Berita - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="admin_berita.php">← Kembali ke Kelola Berita</a>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">Form Publikasi Berita Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- PENTING: enctype multipart/form-data wajib ada jika form mengandung upload file/foto -->
                        <form action="proses_berita.php" method="POST" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Berita</label>
                                <input type="text" name="judul" class="form-control" placeholder="Masukkan judul berita..." required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Isi Berita</label>
                                <textarea name="isi_berita" class="form-control" rows="8" placeholder="Tulis kelengkapan berita di sini..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Upload Foto Berita</label>
                                <input type="file" name="gambar_berita" class="form-control" accept="image/*" required>
                                <small class="text-muted">Format yang diizinkan: JPG, JPEG, PNG.</small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">Publikasikan Berita</button>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
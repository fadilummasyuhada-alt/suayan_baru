<?php
// Mulai session untuk menyimpan status login nanti
session_start();

// Cek apakah ada data yang dikirim dari form (ketika tombol ditekan)
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // LOGIKA LOGIN SEDERHANA (Tanpa database untuk tahap awal)
    // Nanti bisa kita ganti dengan pengecekan ke tabel database
    if ($username == 'admin' && $password == 'admin123') {
        // Jika benar, simpan status ke session dan arahkan ke dashboard
        $_SESSION['status_login'] = true;
        $_SESSION['nama_admin'] = "Administrator";
        
        echo "<script>
                alert('Login Berhasil! Selamat Datang.');
                window.location = 'dashboard_admin.php';
              </script>";
    } else {
        // Jika salah, tampilkan pesan error
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* CSS untuk membuat form login berada persis di tengah layar */
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            background-color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="text-success fw-bold">Login Admin</h3>
            <p class="text-muted">Website Nagari Suayan</p>
        </div>

        <?php if(isset($error)): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn btn-success w-100 mb-3">Masuk</button>
            
            <div class="text-center">
                <a href="index.php" class="text-decoration-none text-secondary">← Kembali ke Halaman Utama</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
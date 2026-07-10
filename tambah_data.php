<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Rumah Warga - Nagari Suayan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Form Pendataan Warga & Rumah</h4>
        </div>
        
        <div class="card-body">
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                
                <h5 class="border-bottom pb-2 mb-3 text-success">1. Data Rumah</h5>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Nomor Rumah</label>
                        <input type="text" name="no_rumah" class="form-control" placeholder="Contoh: 12A / Blok C No. 4" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Foto Rumah</label>
                        <input type="file" name="gambar_rumah" class="form-control" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, JPEG.</small>
                    </div>
                </div>

                <h5 class="border-bottom pb-2 mb-3 text-primary">2. Data Kepala Keluarga</h5>
                <div class="row mb-4">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">NIK</label>
                        <input type="number" name="nik_kk" class="form-control" required>
                    </div>
                    <div class="col-md-8 mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_kk" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir_kk" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir_kk" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Agama</label>
                        <select name="agama_kk" class="form-select" required>
                            <option value="">Pilih Agama...</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                    <h5 class="text-warning mb-0">3. Data Anggota Keluarga</h5>
                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="tambahAnggota()">+ Tambah Anggota</button>
                </div>
                
                <div id="wadah_anggota"></div>

                <hr>
                
                <div class="text-end">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Data</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    let hitungAnggota = 0; // Penanda urutan anggota

    function tambahAnggota() {
        hitungAnggota++;
        const wadah = document.getElementById('wadah_anggota');
        
        // Blok HTML yang akan ditambahkan secara otomatis
        // Perhatikan penggunaan tanda kurung siku [] pada atribut 'name'. Ini penting agar PHP membacanya sebagai Array!
        // Blok HTML yang akan ditambahkan secara otomatis
        const formBaru = `
            <div class="border p-3 mb-3 bg-white rounded position-relative" id="anggota_${hitungAnggota}">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2" onclick="hapusAnggota('anggota_${hitungAnggota}')" aria-label="Close"></button>
                <h6 class="text-secondary">Anggota Keluarga #${hitungAnggota}</h6>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">NIK</label>
                        <input type="number" name="nik_anggota[]" class="form-control" required>
                    </div>
                    <div class="col-md-8 mb-2">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_anggota[]" class="form-control" required>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir_anggota[]" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir_anggota[]" class="form-control" required>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Agama</label>
                        <select name="agama_anggota[]" class="form-select" required>
                            <option value="">Pilih Agama...</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Status Hubungan</label>
                        <select name="status_hubungan_anggota[]" class="form-select" required>
                            <option value="">Pilih Status...</option>
                            <option value="Istri">Istri</option>
                            <option value="Anak">Anak</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                </div>
            </div>
        `;
        // Masukkan blok HTML di atas ke dalam halaman
        wadah.insertAdjacentHTML('beforeend', formBaru);
    }

    // Fungsi untuk menghapus form anggota jika salah klik
    function hapusAnggota(idElemen) {
        document.getElementById(idElemen).remove();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
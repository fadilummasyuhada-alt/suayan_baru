<?php
// 1. Hubungkan ke database
include 'koneksi.php';

// 2. Tangkap Data Rumah dari Form
$no_rumah = $_POST['no_rumah'];

// Proses Upload Foto Rumah
$nama_file = $_FILES['gambar_rumah']['name'];
$tmp_file = $_FILES['gambar_rumah']['tmp_name'];
$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
// Kita ubah nama filenya dengan tambahan waktu (time) agar tidak ada nama file yang bentrok/sama
$nama_gambar_baru = 'rumah_' . time() . '.' . $ext;
$path = "img/" . $nama_gambar_baru;

// Pindahkan file gambar yang diupload ke folder img/
if (move_uploaded_file($tmp_file, $path)) {
    
    // 3. Simpan Data Rumah ke Database (status_validasi otomatis 'Pending' berkat setingan default di phpMyAdmin)
    $query_rumah = "INSERT INTO rumah (no_rumah, gambar_rumah) VALUES ('$no_rumah', '$nama_gambar_baru')";
    $simpan_rumah = mysqli_query($koneksi, $query_rumah);

    if ($simpan_rumah) {
        // AMBIL ID RUMAH YANG BARU SAJA TERSIMPAN! (Ini kunci untuk Foreign Key)
        $id_rumah_baru = mysqli_insert_id($koneksi);

        // 4. Tangkap dan Simpan Data Kepala Keluarga
        $nik_kk = $_POST['nik_kk'];
        $nama_kk = $_POST['nama_kk'];
        $tempat_lahir_kk = $_POST['tempat_lahir_kk'];
        $tgl_lahir_kk = $_POST['tgl_lahir_kk'];
        $agama_kk = $_POST['agama_kk'];
        
        $query_kk = "INSERT INTO warga (nik, nama, tempat_lahir, tanggal_lahir, agama, status_hubungan, id_rumah) 
                     VALUES ('$nik_kk', '$nama_kk', '$tempat_lahir_kk', '$tgl_lahir_kk', '$agama_kk', 'Kepala Keluarga', '$id_rumah_baru')";
        mysqli_query($koneksi, $query_kk);

        // 5. Tangkap dan Simpan Data Anggota Keluarga (Bentuk Array/Dinamis)
        // Cek dulu apakah warga menekan tombol "+ Tambah Anggota"
        // 5. Tangkap dan Simpan Data Anggota Keluarga (Bentuk Array/Dinamis)
        // Cek dulu apakah warga menekan tombol "+ Tambah Anggota"
        if (isset($_POST['nik_anggota'])) {
            $nik_anggota = $_POST['nik_anggota'];
            $nama_anggota = $_POST['nama_anggota'];
            $tempat_lahir_anggota = $_POST['tempat_lahir_anggota']; // Tangkap data baru
            $tgl_lahir_anggota = $_POST['tgl_lahir_anggota']; // Tangkap data baru
            $agama_anggota = $_POST['agama_anggota']; // Tangkap data baru
            $status_hubungan_anggota = $_POST['status_hubungan_anggota'];
            
            // Lakukan perulangan (looping) sebanyak jumlah form anggota yang diisi
            for ($i = 0; $i < count($nik_anggota); $i++) {
                $nik_a = $nik_anggota[$i];
                $nama_a = $nama_anggota[$i];
                $tempat_a = $tempat_lahir_anggota[$i]; // Pecah dari array
                $tgl_a = $tgl_lahir_anggota[$i]; // Pecah dari array
                $agama_a = $agama_anggota[$i]; // Pecah dari array
                $status_a = $status_hubungan_anggota[$i];
                
                // Pastikan NIK anggota tidak kosong sebelum disimpan
                if (!empty($nik_a)) { 
                    // Update Query INSERT-nya agar memasukkan semua data
                    $query_anggota = "INSERT INTO warga (nik, nama, tempat_lahir, tanggal_lahir, agama, status_hubungan, id_rumah) 
                                      VALUES ('$nik_a', '$nama_a', '$tempat_a', '$tgl_a', '$agama_a', '$status_a', '$id_rumah_baru')";
                    mysqli_query($koneksi, $query_anggota);
                }
            }
        }

        // 6. Jika semua sukses, kembalikan warga ke halaman depan dengan pesan sukses
        echo "<script>
                alert('Pendaftaran Berhasil! Data Anda sedang menunggu validasi dari Admin.');
                window.location = 'index.php';
              </script>";
    } else {
        echo "Wah, gagal menyimpan data rumah: " . mysqli_error($koneksi);
    }
} else {
    echo "<script>alert('Gagal mengupload foto rumah! Coba lagi.'); window.history.back();</script>";
}
?>
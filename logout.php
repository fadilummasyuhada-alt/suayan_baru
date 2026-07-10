<?php
session_start();
session_destroy(); // Menghapus semua memori login
echo "<script>
        alert('Anda telah berhasil logout!');
        window.location = 'index.php';
      </script>";
?>
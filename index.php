<?php 
// Sertakan config.php untuk memulai session dan koneksi
include 'config.php'; 

// Cek apakah session status sudah diatur (pengguna sudah login)
if (isset($_SESSION['status']) && $_SESSION['status'] == 'login') {
    // Jika sudah login, arahkan ke Dashboard
    header("Location: dashboard.php");
} else {
    // Jika belum login, arahkan ke halaman Login
    header("Location: login.php");
}

exit;
?>
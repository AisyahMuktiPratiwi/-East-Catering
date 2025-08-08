<?php
// Panggil file koneksi, lokasinya satu level di atas folder 'admin'
require_once '../config.php';

// Cek jika form sudah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_dari_form = $_POST['username'];
    $password_dari_form = $_POST['password'];

    // Cari user di database berdasarkan username
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$username_dari_form]);
    $user = $stmt->fetch();

    // Cek apakah user ditemukan DAN passwordnya cocok
    // Ini adalah cara yang TIDAK AMAN, hanya untuk tes
    if ($user && $password_dari_form == $user['password']) {
        // Jika berhasil, simpan ID admin ke session
        $_SESSION['admin_id'] = $user['id'];
        
        // Arahkan ke halaman dasbor (yang akan kita buat selanjutnya)
        header("Location: dashboard.php");
        exit();
    } else {
        // Jika gagal, kembalikan ke halaman login dengan pesan error
        header("Location: login.php?error=1");
        exit();
    }
}
?>
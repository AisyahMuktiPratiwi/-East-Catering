<?php

// Detail koneksi untuk database di XAMPP
$host = 'localhost';
$db_name = 'east_catering_db'; // Nama database yang Anda buat
$username = 'root'; // Username default XAMPP
$password = ''; // Password default XAMPP adalah kosong

// Perintah untuk mencoba terhubung ke database
try {
    $conn = new PDO("mysql:host={$host};dbname={$db_name}", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan program
    die("Koneksi ke database gagal: " . $e->getMessage());
}

// mengelola sesi login admin
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

?>
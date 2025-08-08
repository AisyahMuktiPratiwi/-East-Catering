<?php
// Aktifkan error reporting di paling atas
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Tes Dimulai...<br>";

// Kita akan tes apakah file config.php bisa ditemukan di lokasi ini
require_once 'backend/config.php';

// Jika baris require_once di atas berhasil, maka pesan ini akan muncul
echo "SELAMAT! File config.php berhasil ditemukan.";

// Kita juga bisa cek apakah koneksi database ($conn) berhasil dibuat di dalam config.php
if (isset($conn)) {
    echo "<br>Koneksi ke database juga SUKSES.";
} else {
    echo "<br>Koneksi ke database GAGAL.";
}
?>
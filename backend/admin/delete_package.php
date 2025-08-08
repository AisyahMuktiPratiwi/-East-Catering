<?php
// Memulai sesi dan memastikan admin sudah login
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Memanggil file konfigurasi untuk koneksi database
require_once '../config.php';

// Memastikan ada ID paket yang dikirim melalui URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // 1. Ambil path gambar dari database sebelum menghapus record
        $sql_select = "SELECT image_url FROM packages WHERE id = ?";
        $stmt_select = $conn->prepare($sql_select);
        $stmt_select->execute([$id]);
        $package = $stmt_select->fetch();

        if ($package) {
            $image_path_from_root = "../../" . $package['image_url'];

            // 2. Hapus file gambar dari server jika ada
            // Ini penting agar server tidak penuh dengan file sampah
            if (file_exists($image_path_from_root)) {
                unlink($image_path_from_root);
            }
        }

        // 3. Hapus record paket dari database
        $sql_delete = "DELETE FROM packages WHERE id = ?";
        $stmt_delete = $conn->prepare($sql_delete);
        $stmt_delete->execute([$id]);

        // 4. Kembali ke halaman kelola paket
        header("Location: manage_packages.php");
        exit();

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }

} else {
    // Jika tidak ada ID, kembali ke halaman kelola paket
    header("Location: manage_packages.php");
    exit();
}
?>
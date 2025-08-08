<?php

// 1. Panggil file koneksi database
require_once 'config.php';

// 2. Cek apakah form sudah di-submit dengan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Ambil data dari form dan bersihkan untuk keamanan
    // Pastikan 'name' di sini cocok dengan atribut 'name' di input HTML Anda
    $fullName = htmlspecialchars($_POST['nama_lengkap']);
    $whatsapp = htmlspecialchars($_POST['nomor_whatsapp']);
    $eventType = htmlspecialchars($_POST['jenis_acara']);
    $guestCount = htmlspecialchars($_POST['jumlah_tamu']);
    $eventDate = htmlspecialchars($_POST['tanggal_acara']);
    $address = htmlspecialchars($_POST['alamat_acara']);
    $packageRequest = htmlspecialchars($_POST['pilihan_paket']);

    // 4. Siapkan perintah SQL untuk memasukkan data ke tabel 'bookings'
    $sql = "INSERT INTO bookings (full_name, whatsapp_number, event_type, guest_count, event_date, address, package_request) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    try {
        // 5. Eksekusi perintah SQL dengan aman menggunakan prepared statement
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $fullName, 
            $whatsapp, 
            $eventType, 
            $guestCount, 
            $eventDate, 
            $address, 
            $packageRequest
        ]);

        // 6. Jika berhasil, arahkan pelanggan ke halaman "terima kasih"
        // Buat file sederhana bernama thank_you.html di folder utama Anda
        header("Location: ../thank_you.html");
        exit();

    } catch (PDOException $e) {
        // Jika gagal, tampilkan pesan error
        die("Gagal menyimpan data ke database: " . $e->getMessage());
    }

} else {
    // Jika file diakses langsung tanpa submit form, arahkan ke halaman utama
    header("Location: ../index.php");
    exit();
}

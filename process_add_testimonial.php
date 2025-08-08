<?php
session_start();
require_once 'backend/config.php';

if (isset($_POST['submit'])) {
  $nama = $_POST['customer_name'];
  $komentar = $_POST['comment'];
  $status = 'Belum Dikonfirmasi';

  $query = "INSERT INTO testimonials (customer_name, comment, status) 
            VALUES (:nama, :komentar, :status)";
  $stmt = $conn->prepare($query);
  $stmt->bindParam(':nama', $nama);
  $stmt->bindParam(':komentar', $komentar);
  $stmt->bindParam(':status', $status);

  if ($stmt->execute()) {
    $_SESSION['sukses'] = "✅ Terima kasih! Testimoni kamu berhasil dikirim dan akan ditampilkan setelah dikonfirmasi admin.";
  } else {
    $_SESSION['sukses'] = "❌ Gagal menyimpan testimoni.";
  }

  header("Location: index.php");
  exit;
}

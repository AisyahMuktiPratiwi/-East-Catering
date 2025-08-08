<?php
require 'vendor/autoload.php';
require_once 'backend/config.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    // Ambil data dari form
    $full_name   = $_POST['full_name'];
    $whatsapp    = $_POST['whatsapp_number'];
    $event_type  = $_POST['event_type'];
    $guest_count = $_POST['guest_count'];
    $event_date  = $_POST['event_date'];
    $address     = $_POST['address'];
    $status      = 'Pending';

    $cart_data = json_decode($_POST['cart_data'], true);

    // Simpan ke bookings
    $stmt = $conn->prepare("INSERT INTO bookings 
        (full_name, whatsapp_number, event_type, guest_count, event_date, address, status, created_at) 
        VALUES (:full_name, :whatsapp, :event_type, :guest_count, :event_date, :address, :status, NOW())");

    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':whatsapp', $whatsapp);
    $stmt->bindParam(':event_type', $event_type);
    $stmt->bindParam(':guest_count', $guest_count);
    $stmt->bindParam(':event_date', $event_date);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':status', $status);
    $stmt->execute();

    $booking_id = $conn->lastInsertId();

    // Simpan ke booking_details
    $detail_stmt = $conn->prepare("INSERT INTO booking_details 
        (booking_id, product_name, price, qty, subtotal) 
        VALUES (:booking_id, :product_name, :price, :qty, :subtotal)");

    foreach ($cart_data as $item) {
        $product  = $item['nama'];
        $price    = $item['harga'];
        $qty      = $item['qty'];
        $subtotal = $price * $qty;

        $detail_stmt->bindParam(':booking_id', $booking_id);
        $detail_stmt->bindParam(':product_name', $product);
        $detail_stmt->bindParam(':price', $price);
        $detail_stmt->bindParam(':qty', $qty);
        $detail_stmt->bindParam(':subtotal', $subtotal);
        $detail_stmt->execute();
    }

    // Ambil data kembali
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = :id");
    $stmt->bindParam(':id', $booking_id);
    $stmt->execute();
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    $stmt = $conn->prepare("SELECT * FROM booking_details WHERE booking_id = :id");
    $stmt->bindParam(':id', $booking_id);
    $stmt->execute();
    $details = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Generate PDF dengan Dompdf
    $html = "<h2>Detail Pemesanan</h2>
    <p><strong>Nama:</strong> {$booking['full_name']}</p>
    <p><strong>WhatsApp:</strong> {$booking['whatsapp_number']}</p>
    <p><strong>Tanggal Acara:</strong> {$booking['event_date']}</p>
    <p><strong>Alamat:</strong> {$booking['address']}</p>
    <h3>Detail Pesanan:</h3>
    <table border='1' cellpadding='5' cellspacing='0'>
    <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>";

    $total = 0;
    foreach ($details as $d) {
        $html .= "<tr>
            <td>{$d['product_name']}</td>
            <td>Rp " . number_format($d['price'], 0, ',', '.') . "</td>
            <td>{$d['qty']}</td>
            <td>Rp " . number_format($d['subtotal'], 0, ',', '.') . "</td>
        </tr>";
        $total += $d['subtotal'];
    }

    $html .= "<tr><td colspan='3'><strong>Total</strong></td>
              <td><strong>Rp " . number_format($total, 0, ',', '.') . "</strong></td></tr></table>";

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $pdf = $dompdf->output();
    $pdf_file = "booking_$booking_id.pdf";
    file_put_contents($pdf_file, $pdf);

    // Kirim Email ke Admin
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'Sfdnlhm03@gmail.com'; 
    $mail->Password = 'tbfd jrmn gkym rwsv'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('aisyahmukti.works@gmail.com', 'East Catering');
    $mail->addAddress('Sfdnlhm03@gmail.com', 'Ilham');
    $mail->addAddress('East.Catering37@gmail.com', 'Admin');
    $mail->addAddress('aisyahmukti.works@gmail.com', 'Admin');
    $mail->addAttachment($pdf_file);

    $mail->isHTML(true);
    $mail->Subject = "Pesanan Baru dari {$booking['full_name']}";
    $mail->Body = "Hai Admin,<br>Ada pesanan baru. Silakan lihat detailnya di PDF terlampir.";

    $mail->send();
    unlink($pdf_file); // hapus file PDF

    echo "<script>alert('✅ Pesanan berhasil dikirim! Tim kami akan menghubungi Anda.'); window.location.href='index.php';</script>";
} catch (Exception $e) {
    echo "<script>alert('❌ Terjadi kesalahan: " . $e->getMessage() . "');</script>";
}
?>

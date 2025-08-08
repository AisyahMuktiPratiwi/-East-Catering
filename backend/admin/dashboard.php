<?php 
require_once 'admin_header.php'; 

// Konfirmasi jika ada aksi ?konfirmasi=id
if (isset($_GET['konfirmasi'])) {
    $booking_id = $_GET['konfirmasi'];
    $update_stmt = $conn->prepare("UPDATE bookings SET status = 'dikonfirmasi' WHERE id = ?");
    $update_stmt->execute([$booking_id]);
    echo "<script>alert('Status berhasil diperbarui menjadi dikonfirmasi'); window.location='dashboard.php';</script>";
    exit;
}

// Ambil statistik
try {
    $stmt_new = $conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
    $count_new_bookings = $stmt_new->fetchColumn();

    $stmt_packages = $conn->query("SELECT COUNT(*) FROM packages");
    $count_total_packages = $stmt_packages->fetchColumn();

    $stmt_confirmed = $conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'dikonfirmasi'");
    $count_confirmed_bookings = $stmt_confirmed->fetchColumn();
} catch (PDOException $e) {
    echo "Error mengambil data statistik: " . $e->getMessage();
    $count_new_bookings = $count_total_packages = $count_confirmed_bookings = 'N/A';
}
?>

<h1>Dasbor</h1>
<hr>

<div class="stat-cards">
    <div class="card">
        <h3><?php echo $count_new_bookings; ?></h3>
        <p>Pesanan Baru</p>
    </div>
    <div class="card">
        <h3><?php echo $count_confirmed_bookings; ?></h3>
        <p>Pesanan Dikonfirmasi</p>
    </div>
    <div class="card">
        <h3><?php echo $count_total_packages; ?></h3>
        <p>Total Paket Tersedia</p>
    </div>
</div>

<h2>Daftar Permintaan Penawaran</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>No. WhatsApp</th>
            <th>Detail Acara</th>
      
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM bookings ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($bookings) > 0):
            foreach ($bookings as $index => $booking):
        ?>
                <tr>
                    <td>
                        <a href="detail_booking.php?id=<?php echo $booking['id']; ?>">
                            <?php echo $booking['id']; ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($booking['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['whatsapp_number']); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($booking['event_type']); ?></strong><br>
                        Tamu: <?php echo htmlspecialchars($booking['guest_count']); ?><br>
                        Tgl: <?php echo date('d M Y', strtotime($booking['event_date'])); ?>
                    </td>
                  
                  <td><?php echo htmlspecialchars($booking['address']); ?></td>
                    <td>
                        <?php if ($booking['status'] === 'pending'): ?>
                            <a href="?konfirmasi=<?php echo $booking['id']; ?>"
                               onclick="return confirm('Yakin ingin konfirmasi pesanan ini?')"
                               style="background-color: red; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none;">
                                Konfirmasi
                            </a>
                        <?php else: ?>
                            <span style="background-color: green; color: white; padding: 5px 10px; border-radius: 5px;">
                                ✔ Dikonfirmasi
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align: center;">Belum ada permintaan penawaran yang masuk.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

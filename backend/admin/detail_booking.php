<?php
require_once 'admin_header.php';

if (!isset($_GET['id'])) {
    echo "<p>ID Booking tidak ditemukan.</p>";
    exit;
}

$booking_id = $_GET['id'];

// Ambil detail keranjang berdasarkan ID booking
$detail_stmt = $conn->prepare("SELECT * FROM booking_details WHERE booking_id = ?");
$detail_stmt->execute([$booking_id]);
$details = $detail_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Detail Booking ID: <?php echo htmlspecialchars($booking_id); ?></h1>
<hr>

<table>
    <thead>
        <tr>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Qty</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($details) > 0): ?>
            <?php
            $total = 0;
            foreach ($details as $item):
                $total += $item['subtotal'];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>Rp<?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>Rp<?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Total</strong></td>
                <td><strong>Rp<?php echo number_format($total, 0, ',', '.'); ?></strong></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada item di pesanan ini.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<p style="margin-top: 20px;">
    <a href="dashboard.php" style="text-decoration: none; color: white; background-color: #333; padding: 8px 12px; border-radius: 5px;">← Kembali ke Dasbor</a>
</p>

</div>
</body>
</html>

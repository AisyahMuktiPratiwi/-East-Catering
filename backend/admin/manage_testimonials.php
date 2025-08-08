<?php 
require_once 'admin_header.php'; 

// Proses konfirmasi testimoni
if (isset($_GET['konfirmasi'])) {
    $testimonial_id = $_GET['konfirmasi'];
    $update_stmt = $conn->prepare("UPDATE testimonials SET status = 'Sudah Dikonfirmasi' WHERE id = ?");
    $update_stmt->execute([$testimonial_id]);
    echo "<script>alert('Testimoni berhasil dikonfirmasi'); window.location='manage_testimonials.php';</script>";
    exit;
}

// Statistik testimoni
try {
    $stmt_pending = $conn->query("SELECT COUNT(*) FROM testimonials WHERE status = 'Belum Dikonfirmasi'");
    $count_pending = $stmt_pending->fetchColumn();

    $stmt_confirmed = $conn->query("SELECT COUNT(*) FROM testimonials WHERE status = 'Sudah Dikonfirmasi'");
    $count_confirmed = $stmt_confirmed->fetchColumn();
} catch (PDOException $e) {
    echo "Gagal mengambil data statistik: " . $e->getMessage();
    $count_pending = $count_confirmed = 'N/A';
}
?>

<h1>Dasbor Testimoni</h1>
<hr>

<!-- Kartu Statistik -->
<div class="stat-cards" style="display: flex; gap: 20px; margin-bottom: 20px;">
    <div class="card" style="flex: 1; padding: 20px; background-color: #f8d7da; border-radius: 8px;">
        <h3 style="margin: 0;"><?php echo $count_pending; ?></h3>
        <p>Testimoni Belum Dikonfirmasi</p>
    </div>
    <div class="card" style="flex: 1; padding: 20px; background-color: #d4edda; border-radius: 8px;">
        <h3 style="margin: 0;"><?php echo $count_confirmed; ?></h3>
        <p>Testimoni Dikonfirmasi</p>
    </div>
</div>

<h2>Daftar Testimoni</h2>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Komentar</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM testimonials ORDER BY created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($testimonials) > 0):
            foreach ($testimonials as $testimonial):
        ?>
                <tr>
                    <td><?php echo $testimonial['id']; ?></td>
                    <td><?php echo htmlspecialchars($testimonial['customer_name']); ?></td>
                    <td><?php echo htmlspecialchars($testimonial['comment']); ?></td>
                    <td><?php echo htmlspecialchars($testimonial['status']); ?></td>
                    <td>
                        <?php if ($testimonial['status'] === 'Belum Dikonfirmasi'): ?>
                            <a href="?konfirmasi=<?php echo $testimonial['id']; ?>"
                               onclick="return confirm('Konfirmasi testimoni ini?')"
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
                <td colspan="5" style="text-align: center;">Belum ada testimoni.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php
require_once 'admin_header.php';
require_once '../config.php'; // ← koneksi PDO di sini

// Ambil data dari database
$sql = "SELECT * FROM packages ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1>Kelola Paket</h1>
    <a href="add_package.php" class="btn btn-primary">Tambah Paket Baru</a>
</div>
<hr>

<table>
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Paket</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($packages) > 0): ?>
            <?php foreach ($packages as $pkg): ?>
                <tr>
                    <td>
                       <img src="/joki/feane/feane/<?php echo htmlspecialchars($pkg['image_url']); ?>" alt="" width="100">

                    </td>
                    <td><?php echo htmlspecialchars($pkg['name']); ?></td>
                    <td><?php echo htmlspecialchars($pkg['category']); ?></td>
                    <td>Rp <?php echo number_format($pkg['price']); ?> / <?php echo htmlspecialchars($pkg['price_type']); ?></td>
                   <td>
    <a href="edit_package.php?id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-warning me-1">Edit</a>
    <a href="delete_package.php?id=<?php echo $pkg['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
</td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align: center;">Belum ada paket yang ditambahkan.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</div>
</body>
</html>

<?php
require_once 'admin_header.php';
require_once '../config.php';  // agar $conn tersedia

// Validasi ID
if (!isset($_GET['id'])) {
    header("Location: manage_packages.php");
    exit();
}

$id = $_GET['id'];

// Ambil data dari database
$sql = "SELECT * FROM packages WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$package = $stmt->fetch();

if (!$package) {
    header("Location: manage_packages.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Paket</title>
    <style>
        .form-group {
            margin-bottom: 15px;
        }
        input, select, textarea {
            width: 100%;
            padding: 8px;
        }
        img {
            margin-top: 8px;
        }
        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
      .container {
    padding: 20px;
    max-width: 1000px; /* ← diperlebar */
    margin: auto;
    background-color: #fdfdfd;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

    </style>
</head>
<body>

<div class="container">
    <h1>Edit Paket: <?php echo htmlspecialchars($package['name']); ?></h1>
    <hr>

    <form action="process_edit_package.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $package['id']; ?>">

        <div class="form-group">
            <label>Nama Paket</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($package['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="category" required>
                <option value="catering" <?php if ($package['category'] == 'catering') echo 'selected'; ?>>Catering</option>
                <option value="gubukan" <?php if ($package['category'] == 'gubukan') echo 'selected'; ?>>Gubukan</option>
                <option value="souvenir" <?php if ($package['category'] == 'souvenir') echo 'selected'; ?>>Souvenir</option>
            </select>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4"><?php echo htmlspecialchars($package['description']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Detail Item (pisahkan dengan koma)</label>
            <textarea name="item_details" rows="4"><?php echo htmlspecialchars($package['item_details']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Harga (angka saja)</label>
            <input type="number" name="price" value="<?php echo htmlspecialchars($package['price']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tipe Harga</label>
            <input type="text" name="price_type" value="<?php echo htmlspecialchars($package['price_type']); ?>" required>
        </div>

        <div class="form-group">
            <label>Gambar Saat Ini</label><br>
            <img src="../../<?php echo htmlspecialchars($package['image_url']); ?>" width="150">
            <input type="hidden" name="old_image" value="<?php echo $package['image_url']; ?>">

           
        </div>

        <div class="form-group">
            
            <label>Upload Gambar Baru (opsional)</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit">Update Paket</button>
    </form>
</div>

</body>
</html>

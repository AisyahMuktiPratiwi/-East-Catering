<?php
require_once '../config.php';

// Ambil data dari form
$id           = $_POST['id'];
$name         = $_POST['name'];
$category     = $_POST['category'];
$description  = $_POST['description'];
$item_details = $_POST['item_details'];
$price        = $_POST['price'];
$price_type   = $_POST['price_type'];
$old_image    = $_POST['old_image'];

// Gunakan gambar lama secara default
$image_url = $old_image;

// Cek apakah ada file gambar baru diupload
if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {

$uploadDir = '../../images/';
$imageName = time() . '_' . basename($_FILES['image']['name']);
$imageTmp = $_FILES['image']['tmp_name'];
$image_url = 'images/' . $imageName;
$uploadPath = $uploadDir . $imageName;


    // Buat folder jika belum ada
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file($imageTmp, $uploadPath);
}

// Update ke database
$sql = "UPDATE packages SET 
            name = ?, 
            category = ?, 
            description = ?, 
            item_details = ?, 
            price = ?, 
            price_type = ?, 
            image_url = ?
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([
    $name,
    $category,
    $description,
    $item_details,
    $price,
    $price_type,
    $image_url,
    $id
]);

// Redirect balik ke halaman manajemen
header("Location: manage_packages.php");
exit;

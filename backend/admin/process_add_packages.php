<?php
require_once 'admin_header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $item_details = $_POST['item_details'];
    $price = $_POST['price'];
    $price_type = $_POST['price_type'];
    $image_path = '';

    // Proses upload gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../images/"; // Path dari backend/admin/ ke folder images
        $image_name = uniqid() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "images/" . $image_name; // Path yang disimpan ke database
        } else {
            die("Sorry, there was an error uploading your file.");
        }
    }

    // Masukkan data ke database
    $sql = "INSERT INTO packages (name, category, description, item_details, price, price_type, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if($stmt->execute([$name, $category, $description, $item_details, $price, $price_type, $image_path])) {
        // Jika berhasil, kembali ke halaman kelola paket
        header("Location: manage_packages.php");
        exit();
    } else {
        echo "Error: Gagal menyimpan data.";
    }
}
?>
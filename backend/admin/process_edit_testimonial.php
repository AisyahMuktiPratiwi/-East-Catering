<?php
require_once 'admin_header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $customer_name = $_POST['customer_name'];
    $comment = $_POST['comment'];
    $image_path = $_POST['old_image']; // Gunakan path gambar lama sebagai default

    // Cek jika ada file gambar baru yang di-upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Hapus gambar lama jika ada
        if (file_exists("../../" . $image_path)) {
            unlink("../../" . $image_path);
        }

        // Upload gambar baru
        $target_dir = "../../images/";
        $image_name = uniqid() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "images/" . $image_name; // Gunakan path gambar baru
        }
    }

    // Update data di database
    $sql = "UPDATE testimonials SET customer_name = ?, comment = ?, image_url = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if($stmt->execute([$customer_name, $comment, $image_path, $id])) {
        header("Location: manage_testimonials.php");
        exit();
    } else {
        echo "Error: Gagal mengupdate data.";
    }
}
?>
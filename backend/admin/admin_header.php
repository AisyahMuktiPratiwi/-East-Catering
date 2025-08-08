<?php
// File ini akan selalu ada di paling atas setiap halaman admin
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once '../config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dasbor</title>
    <style>
    body { font-family: sans-serif; margin: 0; background-color: #f4f7f6; }
    .admin-nav { background-color: #222831; padding: 1rem; display: flex; justify-content: space-between; align-items: center; }
    .admin-nav a { color: white; text-decoration: none; margin: 0 15px; font-size: 1rem; }
    .admin-nav a.logout { background-color: #e74c3c; padding: 8px 15px; border-radius: 5px; }
    .container { padding: 2rem; }
    
    /* CSS LAMA ANDA UNTUK TABEL DAN FORM */
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
    th { background-color: #343a40; color: white; }
    .btn { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: white; border: none; cursor: pointer; }
    .btn-primary { background-color: #007bff; }
    .form-group { margin-bottom: 1rem; }
    .form-group label { display: block; margin-bottom: 5px; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }

    /* --- TAMBAHKAN CSS BARU INI --- */
    .stat-cards {
        display: flex;
        gap: 20px;
        margin-bottom: 2rem;
    }
    .card {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        flex-grow: 1;
        text-align: center;
    }
    .card h3 {
        margin: 0;
        font-size: 2.5rem;
        color: #222831;
    }
    .card p {
        margin: 5px 0 0 0;
        color: #6c757d;
        font-size: 1rem;
    }
    /* --- AKHIR DARI CSS BARU --- */
</style>
</head>
<body>
    <nav class="admin-nav">
        <div>
            <a href="dashboard.php">Kelola Pesanan</a>
            <a href="manage_packages.php">Kelola Paket</a>
             <a href="manage_testimonials.php">Kelola Testimonial</a>
        </div>
        <div>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </nav>
    <div class="container">
          <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
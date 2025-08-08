<?php
// Ganti tulisan di dalam kutip dengan password yang Anda inginkan
$password_pilihan_anda = "admin12345";

echo password_hash($password_pilihan_anda, PASSWORD_DEFAULT);
?>
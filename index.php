<?php
require_once 'config/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">☁️ Rey Cloud</div>
    <div>
        <a href="index.php">Home</a>
        <?php if(isLoggedIn()): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</div>

<section class="hero">
    <div>
        <h1>Cloud Storage Sederhana dengan Hak Akses Pengguna</h1>
        <p>
            Rey Cloud adalah website penyimpanan file berbasis PHP yang mendukung
            level pengguna Admin, User, Viewer, dan Guest.
        </p>
        <br>
        <a href="login.php" class="btn">Masuk ke Dashboard</a>
    </div>

    <div class="card">
        <h2>Fitur Utama</h2>
        <p>✅ Upload file dengan batas ukuran</p>
        <p>✅ Validasi jenis file</p>
        <p>✅ Role Admin, User, Viewer, Guest</p>
        <p>✅ Hak akses file berdasarkan pengguna</p>
        <p>✅ Tampilan modern dan profesional</p>
    </div>
</section>

<div class="footer">
    &copy; <?= date('Y'); ?> Rey Cloud - Cloud Computing Project
</div>

</body>
</html>
<?php
require_once 'config/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users = readJson(DATA_USERS);

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    foreach ($users as $user) {
        if (
            $user['username'] === $username &&
            (
                $user['password'] === $password ||
                password_verify($password, $user['password'])
            )
        ) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            header("Location: dashboard.php");
            exit;
        }
    }

    $error = 'Username atau password salah.';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Rey Cloud</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="login-modern">

<div class="login-wrapper">

    <div class="login-brand">
        <div class="cloud-icon">☁️</div>
        <h1>Rey Cloud</h1>
        <p>Simpan. Kelola. Akses file Anda dengan mudah.</p>

        <div class="brand-features">
            <div class="feature-item">
                <span>🛡️</span>
                <div>
                    <h4>Aman & Terpercaya</h4>
                    <p>File tersimpan dengan pengelolaan akses pengguna.</p>
                </div>
            </div>

            <div class="feature-item">
                <span>📁</span>
                <div>
                    <h4>Kelola dengan Mudah</h4>
                    <p>Upload, download, dan hapus file secara praktis.</p>
                </div>
            </div>

            <div class="feature-item">
                <span>👥</span>
                <div>
                    <h4>Akses Berbasis Peran</h4>
                    <p>Admin, User, Viewer, dan Guest.</p>
                </div>
            </div>
        </div>

        <small>© <?= date('Y'); ?> Rey Cloud</small>
    </div>

    <div class="login-form-area">
        <div class="login-card-modern">
            <h2>Login ke Rey Cloud</h2>
            <p class="subtitle">Masuk untuk mengakses dashboard Anda</p>

            <?php if ($error): ?>
                <div class="login-alert">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group">
                    <span>👤</span>
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="input-group">
                    <span>🔒</span>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit" class="login-btn">
                    Masuk →
                </button>
            </form>

            <a href="index.php" class="back-link">← Kembali ke Beranda</a>
        </div>
    </div>

</div>

</body>
</html>
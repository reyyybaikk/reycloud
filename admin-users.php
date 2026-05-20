<?php
require_once 'config/auth.php';
requireRole('admin');

$users = readJson(DATA_USERS);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($name && $username && $password) {
        $users[] = [
            'id' => time(),
            'name' => $name,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role
        ];

        writeJson(DATA_USERS, $users);
        $success = 'User berhasil ditambahkan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola User - Rey Cloud</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">☁️ Rey Cloud</div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Kelola Pengguna</h2>

        <?php if($success): ?>
            <div class="alert success"><?= $success; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="name" placeholder="Nama lengkap" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role">
                <option value="admin">Admin</option>
                <option value="user">User</option>
                <option value="viewer">Viewer</option>
            </select>

            <button class="btn" type="submit">Tambah User</button>
        </form>
    </div>

    <div class="card">
        <h2>Daftar User</h2>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Role</th>
            </tr>

            <?php foreach($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1; ?></td>
                <td><?= htmlspecialchars($u['name']); ?></td>
                <td><?= htmlspecialchars($u['username']); ?></td>
                <td><span class="badge"><?= strtoupper($u['role']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

</body>
</html>
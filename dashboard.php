<?php
require_once 'config/auth.php';
requireLogin();

$user = getCurrentUser();
$files = readJson(DATA_FILES);

$visibleFiles = [];

foreach ($files as $file) {
    if ($user['role'] === 'admin') {
        $visibleFiles[] = $file;
    } elseif ($user['role'] === 'user' && $file['owner_id'] == $user['id']) {
        $visibleFiles[] = $file;
    } elseif ($user['role'] === 'viewer' && $file['visibility'] === 'public') {
        $visibleFiles[] = $file;
    }
}

$totalSize = 0;
foreach ($visibleFiles as $f) {
    $totalSize += $f['size'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Rey Cloud</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="navbar">
    <div class="logo">☁️ Rey Cloud</div>
    <div>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <?php if($user['role'] === 'admin'): ?>
            <a href="admin-users.php">Kelola User</a>
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="card">
        <h2>Selamat datang, <?= htmlspecialchars($user['name']); ?></h2>
        <p>Role Anda: <span class="badge"><?= strtoupper($user['role']); ?></span></p>
    </div>

    <div class="grid">
        <div class="stat">
            <h3>Total File</h3>
            <p><?= count($visibleFiles); ?></p>
        </div>
        <div class="stat">
            <h3>Total Ukuran</h3>
            <p><?= formatFileSize($totalSize); ?></p>
        </div>
        <div class="stat">
            <h3>Batas Upload</h3>
            <p>5 MB</p>
        </div>
        <div class="stat">
            <h3>Status</h3>
            <p>Aktif</p>
        </div>
    </div>

    <?php if($user['role'] === 'admin' || $user['role'] === 'user'): ?>
    <div class="card">
        <h2>Upload File</h2>

        <form action="upload.php" method="POST" enctype="multipart/form-data">
            <input type="file" name="fileToUpload" required>

            <select name="visibility">
                <option value="private">Private - hanya pemilik/admin</option>
                <option value="public">Public - dapat dilihat viewer</option>
            </select>

            <button class="btn" type="submit">Upload File</button>
        </form>

        <p>
            File diperbolehkan:
            <b>jpg, jpeg, png, pdf, doc, docx, txt, zip</b>.
            Maksimal ukuran: <b>5 MB</b>.
        </p>
    </div>
    <?php endif; ?>

    <div class="card">
        <h2>Daftar File</h2>

        <?php if(count($visibleFiles) > 0): ?>
        <table>
            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Ukuran</th>
                <th>Visibility</th>
                <th>Pemilik</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>

            <?php foreach($visibleFiles as $i => $file): ?>
            <tr>
                <td><?= $i + 1; ?></td>
                <td><?= htmlspecialchars($file['original_name']); ?></td>
                <td><?= formatFileSize($file['size']); ?></td>
                <td><span class="badge"><?= $file['visibility']; ?></span></td>
                <td><?= htmlspecialchars($file['owner_name']); ?></td>
                <td><?= $file['uploaded_at']; ?></td>
                <td>
                    <a class="btn btn-green" href="download.php?id=<?= $file['id']; ?>">Download</a>

                    <?php if($user['role'] === 'admin' || ($user['role'] === 'user' && $file['owner_id'] == $user['id'])): ?>
                        <a class="btn btn-danger" onclick="return confirm('Yakin hapus file ini?')" href="delete.php?id=<?= $file['id']; ?>">Hapus</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>

        </table>
        <?php else: ?>
            <p>Belum ada file yang dapat ditampilkan.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
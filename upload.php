<?php
require_once 'config/auth.php';
requireRole(['admin', 'user']);

global $allowedExtensions, $allowedMimeTypes;

$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

if (!isset($_FILES['fileToUpload'])) {
    die("Tidak ada file yang dikirim.");
}

$file = $_FILES['fileToUpload'];
$visibility = $_POST['visibility'] ?? 'private';

if ($file['error'] !== UPLOAD_ERR_OK) {
    die("Terjadi error saat upload.");
}

if ($file['size'] > MAX_FILE_SIZE) {
    die("File terlalu besar. Maksimal 5 MB.");
}

$originalName = sanitizeFileName($file['name']);
$extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

if (!in_array($extension, $allowedExtensions)) {
    die("Jenis file tidak diperbolehkan.");
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowedMimeTypes)) {
    die("Tipe file tidak valid.");
}

$storedName = time() . '_' . uniqid() . '_' . $originalName;
$targetPath = UPLOAD_DIR . $storedName;

if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    die("Upload gagal.");
}

$files = readJson(DATA_FILES);

$newFile = [
    'id' => time() . rand(100, 999),
    'original_name' => $originalName,
    'stored_name' => $storedName,
    'size' => $file['size'],
    'mime' => $mime,
    'visibility' => $visibility === 'public' ? 'public' : 'private',
    'owner_id' => $user['id'],
    'owner_name' => $user['name'],
    'uploaded_at' => date('Y-m-d H:i:s')
];

$files[] = $newFile;
writeJson(DATA_FILES, $files);

redirect('dashboard.php');
<?php
require_once 'config/auth.php';
requireLogin();

$user = getCurrentUser();
$id = $_GET['id'] ?? '';

$files = readJson(DATA_FILES);
$targetFile = null;

foreach ($files as $file) {
    if ($file['id'] == $id) {
        $targetFile = $file;
        break;
    }
}

if (!$targetFile) {
    die("File tidak ditemukan.");
}

$canDownload = false;

if ($user['role'] === 'admin') {
    $canDownload = true;
} elseif ($user['role'] === 'user' && $targetFile['owner_id'] == $user['id']) {
    $canDownload = true;
} elseif ($user['role'] === 'viewer' && $targetFile['visibility'] === 'public') {
    $canDownload = true;
}

if (!$canDownload) {
    die("Anda tidak memiliki akses untuk download file ini.");
}

$path = UPLOAD_DIR . $targetFile['stored_name'];

if (!file_exists($path)) {
    die("File fisik tidak ditemukan.");
}

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $targetFile['original_name'] . '"');
header('Content-Length: ' . filesize($path));

readfile($path);
exit;
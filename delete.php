<?php
require_once 'config/auth.php';
requireLogin();

$user = getCurrentUser();
$id = $_GET['id'] ?? '';

$files = readJson(DATA_FILES);
$newFiles = [];
$deleted = false;

foreach ($files as $file) {
    if ($file['id'] == $id) {

        $canDelete = false;

        if ($user['role'] === 'admin') {
            $canDelete = true;
        } elseif ($user['role'] === 'user' && $file['owner_id'] == $user['id']) {
            $canDelete = true;
        }

        if (!$canDelete) {
            die("Anda tidak memiliki akses untuk menghapus file ini.");
        }

        $path = UPLOAD_DIR . $file['stored_name'];

        if (file_exists($path)) {
            unlink($path);
        }

        $deleted = true;
        continue;
    }

    $newFiles[] = $file;
}

if ($deleted) {
    writeJson(DATA_FILES, $newFiles);
}

redirect('dashboard.php');
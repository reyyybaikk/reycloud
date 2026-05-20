<?php
session_start();

define('APP_NAME', 'Rey Cloud');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('DATA_USERS', __DIR__ . '/../data/users.json');
define('DATA_FILES', __DIR__ . '/../data/files.json');

define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB

$allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'txt', 'zip'];
$allowedMimeTypes = [
    'image/jpeg',
    'image/png',
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'text/plain',
    'application/zip',
    'application/x-zip-compressed'
];

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
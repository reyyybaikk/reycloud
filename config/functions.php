<?php
require_once __DIR__ . '/config.php';

function readJson($path) {
    if (!file_exists($path)) {
        file_put_contents($path, json_encode([]));
    }

    $data = json_decode(file_get_contents($path), true);
    return is_array($data) ? $data : [];
}

function writeJson($path, $data) {
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
}

function formatFileSize($bytes) {
    if ($bytes >= 1024 * 1024) return round($bytes / (1024 * 1024), 2) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 2) . ' KB';
    return $bytes . ' B';
}

function sanitizeFileName($name) {
    return preg_replace('/[^A-Za-z0-9._-]/', '_', basename($name));
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn() {
    return isset($_SESSION['user']);
}

function hasRole($roles) {
    if (!isLoggedIn()) return false;

    if (is_string($roles)) {
        $roles = [$roles];
    }

    return in_array($_SESSION['user']['role'], $roles);
}

function redirect($url) {
    header("Location: $url");
    exit;
}
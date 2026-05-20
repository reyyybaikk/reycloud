<?php
require_once __DIR__ . '/functions.php';

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireRole($roles) {
    requireLogin();

    if (!hasRole($roles)) {
        die("Akses ditolak.");
    }
}
<?php
session_start();

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function authenticateAdmin($username, $password) {
    // In production, use database with password_hash()
    return $username === 'admin' && $password === 'admin123';
}

function logoutAdmin() {
    $_SESSION = [];
    session_destroy();
}

function requireAdminAuth() {
    if (!isAdminLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}
?>
<?php
// auth_helpers.php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function hasRole($role) {
    if (!isLoggedIn()) return false;
    
    // Super admin has all permissions essentially, but let's be explicit
    if ($_SESSION['role'] === 'super_admin') return true;
    
    // If admin is required, check if user is admin
    if ($role === 'admin' && $_SESSION['role'] === 'admin') return true;
    
    return $_SESSION['role'] === $role;
}

function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        // Redirect to their respective dashboards if they are unauthorized
        if ($_SESSION['role'] === 'user') {
            header("Location: user_dashboard.php");
            exit();
        } elseif ($_SESSION['role'] === 'admin') {
            header("Location: admin_dashboard.php");
            exit();
        } else {
            header("Location: index.php");
            exit();
        }
    }
}
?>

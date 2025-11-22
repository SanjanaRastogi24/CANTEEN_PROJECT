<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /canteen/auth/login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['user_role'] !== 'admin') {
        header("Location: /canteen/student/index.php");
        exit;
    }
}

function require_student() {
    require_login();
    if ($_SESSION['user_role'] !== 'student') {
        header("Location: /canteen/admin/dashboard.php");
        exit;
    }
}

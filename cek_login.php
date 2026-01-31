<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'daftar.php';
    header("Location: login.php");
    exit;
}

// Kalau admin, jangan ke form user
if ($_SESSION['role'] == 1) {
    header("Location: admin/index.php");
    exit;
}

// User lanjut daftar
header("Location: daftar.php");
exit;

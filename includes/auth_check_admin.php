<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

checkSessionTimeout();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    redirect('/auth/login.php');
}

if (($_SESSION['status'] ?? 'active') !== 'active') {
    session_destroy();
    redirect('/auth/login.php');
}

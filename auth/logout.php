<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (isset($_SESSION['user_id'])) {
    logActivity($pdo, (int) $_SESSION['user_id'], 'User logged out');
}

session_unset();
session_destroy();

redirect('/auth/login.php?logout=1');

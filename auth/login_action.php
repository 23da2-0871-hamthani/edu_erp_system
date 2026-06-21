<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/auth/login.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    redirect('/auth/login.php?error=' . urlencode('Invalid request. Please try again.'));
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    redirect('/auth/login.php?error=' . urlencode('Username and password are required.'));
}

$stmt = $pdo->prepare('SELECT user_id, username, password, role, student_id, status FROM users WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    redirect('/auth/login.php?error=' . urlencode('Invalid username or password.'));
}

if ($user['status'] !== 'active') {
    redirect('/auth/login.php?error=' . urlencode('Your account is inactive. Contact administrator.'));
}

session_regenerate_id(true);

$_SESSION['user_id'] = (int) $user['user_id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];
$_SESSION['status'] = $user['status'];
$_SESSION['student_id'] = $user['student_id'] ? (int) $user['student_id'] : null;
$_SESSION['last_activity'] = time();

logActivity($pdo, (int) $user['user_id'], 'User logged in');

if ($user['role'] === 'admin') {
    redirect('/admin/dashboard.php');
}

redirect('/student/dashboard.php');

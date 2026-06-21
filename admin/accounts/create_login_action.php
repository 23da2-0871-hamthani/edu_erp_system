<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/students/list.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/students/list.php');
}

$studentId = (int) ($_POST['student_id'] ?? 0);
$action = $_POST['action'] ?? 'create';

$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    flashMessage('error', 'Student not found.');
    redirect('/admin/students/list.php');
}

$accountStmt = $pdo->prepare('SELECT user_id FROM users WHERE student_id = ?');
$accountStmt->execute([$studentId]);
$existing = $accountStmt->fetch();

if ($action === 'create' && $existing) {
    flashMessage('error', 'Login account already exists for this student.');
    redirect('/admin/accounts/create_login.php?student_id=' . $studentId);
}

if ($action === 'reset' && !$existing) {
    flashMessage('error', 'No account to reset.');
    redirect('/admin/accounts/create_login.php?student_id=' . $studentId);
}

$username = generateUsername($student['full_name'], $student['admission_no']);
$plainPassword = generatePassword(12);
$hash = password_hash($plainPassword, PASSWORD_BCRYPT);

// Ensure unique username
$baseUsername = $username;
$suffix = 1;
while (true) {
    $check = $pdo->prepare('SELECT user_id FROM users WHERE username = ?' . ($existing ? ' AND user_id != ?' : ''));
    $params = [$username];
    if ($existing) $params[] = $existing['user_id'];
    $check->execute($params);
    if (!$check->fetch()) break;
    $username = $baseUsername . $suffix++;
}

if ($existing) {
    $upd = $pdo->prepare('UPDATE users SET password = ?, username = ?, status = ? WHERE user_id = ?');
    $upd->execute([$hash, $username, 'active', $existing['user_id']]);
    logActivity($pdo, (int)$_SESSION['user_id'], "Reset login for student ID $studentId");
} else {
    $ins = $pdo->prepare('INSERT INTO users (username, password, role, student_id, status) VALUES (?, ?, ?, ?, ?)');
    $ins->execute([$username, $hash, 'student', $studentId, 'active']);
    logActivity($pdo, (int)$_SESSION['user_id'], "Created login for student ID $studentId");
}

$_SESSION['new_credentials'] = ['username' => $username, 'password' => $plainPassword];
redirect('/admin/accounts/create_login.php?student_id=' . $studentId);

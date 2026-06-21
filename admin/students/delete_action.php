<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/students/list.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/students/list.php');
}

$id = (int) ($_POST['student_id'] ?? 0);
$stmt = $pdo->prepare('SELECT full_name, admission_no FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    flashMessage('error', 'Student not found.');
    redirect('/admin/students/list.php');
}

$del = $pdo->prepare('DELETE FROM students WHERE student_id = ?');
$del->execute([$id]);

logActivity($pdo, (int)$_SESSION['user_id'], "Deleted student: {$student['full_name']} ({$student['admission_no']})");
flashMessage('success', 'Student deleted. Related attendance, fees, and login accounts were removed.');
redirect('/admin/students/list.php');

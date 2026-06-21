<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/attendance/reports.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/attendance/reports.php');
}

$id = (int) ($_POST['attendance_id'] ?? 0);
$status = $_POST['status'] ?? '';
$remarks = trim($_POST['remarks'] ?? '') ?: null;

if ($id <= 0 || !in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
    flashMessage('error', 'Invalid attendance data.');
    redirect('/admin/attendance/reports.php');
}

$upd = $pdo->prepare('UPDATE attendance SET status = ?, remarks = ?, marked_by = ? WHERE attendance_id = ?');
$upd->execute([$status, $remarks, (int)$_SESSION['user_id'], $id]);

flashMessage('success', 'Attendance record updated.');
redirect('/admin/attendance/reports.php');

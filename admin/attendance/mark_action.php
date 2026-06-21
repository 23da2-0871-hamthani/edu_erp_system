<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/attendance/mark.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/attendance/mark.php');
}

$class = trim($_POST['class'] ?? '');
$date = $_POST['date'] ?? '';
$statuses = $_POST['status'] ?? [];
$remarks = $_POST['remarks'] ?? [];
$markedBy = (int) $_SESSION['user_id'];

if (!$class || !$date || empty($statuses)) {
    flashMessage('error', 'Invalid attendance data.');
    redirect('/admin/attendance/mark.php');
}

$upsert = $pdo->prepare('INSERT INTO attendance (student_id, attendance_date, status, remarks, marked_by)
    VALUES (?, ?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks), marked_by = VALUES(marked_by)');

foreach ($statuses as $studentId => $status) {
    $studentId = (int) $studentId;
    if (!in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
        continue;
    }
    $remark = trim($remarks[$studentId] ?? '') ?: null;
    $upsert->execute([$studentId, $date, $status, $remark, $markedBy]);
}

logActivity($pdo, $markedBy, "Marked attendance for class $class on $date");
flashMessage('success', 'Attendance saved successfully.');
redirect('/admin/attendance/mark.php?class=' . urlencode($class) . '&date=' . urlencode($date));

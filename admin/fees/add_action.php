<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/fees/add.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/fees/add.php');
}

$studentId = (int) ($_POST['student_id'] ?? 0);
$feeType = trim($_POST['fee_type'] ?? '');
$amount = (float) ($_POST['amount'] ?? 0);
$dueDate = $_POST['due_date'] ?? '';
$remarks = trim($_POST['remarks'] ?? '') ?: null;

if ($studentId <= 0 || $feeType === '' || $amount <= 0 || !$dueDate) {
    flashMessage('error', 'Please fill all required fields.');
    redirect('/admin/fees/add.php');
}

$check = $pdo->prepare('SELECT student_id FROM students WHERE student_id = ?');
$check->execute([$studentId]);
if (!$check->fetch()) {
    flashMessage('error', 'Invalid student.');
    redirect('/admin/fees/add.php');
}

$status = computeFeeStatus($amount, 0, $dueDate);

$stmt = $pdo->prepare('INSERT INTO fees (student_id, fee_type, amount, paid_amount, due_date, status, remarks) VALUES (?, ?, ?, 0, ?, ?, ?)');
$stmt->execute([$studentId, $feeType, $amount, $dueDate, $status, $remarks]);

logActivity($pdo, (int)$_SESSION['user_id'], "Added fee $feeType for student ID $studentId");
flashMessage('success', 'Fee record created.');
redirect('/admin/fees/list.php');

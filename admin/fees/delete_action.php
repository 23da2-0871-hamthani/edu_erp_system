<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/fees/list.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/fees/list.php');
}

$id = (int) ($_POST['fee_id'] ?? 0);
$del = $pdo->prepare('DELETE FROM fees WHERE fee_id = ?');
$del->execute([$id]);

logActivity($pdo, (int)$_SESSION['user_id'], "Deleted fee ID $id");
flashMessage('success', 'Fee record deleted.');
redirect('/admin/fees/list.php');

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
$stmt = $pdo->prepare('SELECT * FROM fees WHERE fee_id = ?');
$stmt->execute([$id]);
$fee = $stmt->fetch();

if (!$fee) {
    flashMessage('error', 'Fee not found.');
    redirect('/admin/fees/list.php');
}

$feeType = trim($_POST['fee_type'] ?? '');
$amount = (float) ($_POST['amount'] ?? 0);
$paidAmount = (float) ($_POST['paid_amount'] ?? 0);
$dueDate = $_POST['due_date'] ?? '';
$paidDate = trim($_POST['paid_date'] ?? '') ?: null;
$paymentMethod = trim($_POST['payment_method'] ?? '') ?: null;
$receiptNo = trim($_POST['receipt_no'] ?? '') ?: null;
$remarks = trim($_POST['remarks'] ?? '') ?: null;

if ($feeType === '' || $amount <= 0 || !$dueDate) {
    flashMessage('error', 'Invalid fee data.');
    redirect('/admin/fees/edit.php?id=' . $id);
}

if ($paidAmount >= $amount) {
    $status = 'paid';
    if (!$paidDate) $paidDate = date('Y-m-d');
    if (!$receiptNo) $receiptNo = 'RCP' . date('Y') . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
} else {
    $status = computeFeeStatus($amount, $paidAmount, $dueDate);
    if ($paidAmount <= 0) {
        $paidDate = null;
        $paymentMethod = null;
    }
}

$upd = $pdo->prepare('UPDATE fees SET fee_type=?, amount=?, paid_amount=?, due_date=?, paid_date=?, status=?, payment_method=?, receipt_no=?, remarks=? WHERE fee_id=?');
$upd->execute([$feeType, $amount, $paidAmount, $dueDate, $paidDate, $status, $paymentMethod, $receiptNo, $remarks, $id]);

logActivity($pdo, (int)$_SESSION['user_id'], "Updated fee ID $id");
flashMessage('success', 'Fee updated successfully.');
redirect('/admin/fees/list.php');

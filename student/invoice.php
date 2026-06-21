<?php
require_once __DIR__ . '/../includes/auth_check_student.php';

$id = (int) ($_GET['id'] ?? 0);
$studentId = (int) $_SESSION['student_id'];

$stmt = $pdo->prepare('SELECT f.*, s.full_name, s.admission_no, s.class, s.section
    FROM fees f JOIN students s ON s.student_id = f.student_id
    WHERE f.fee_id = ? AND f.student_id = ?');
$stmt->execute([$id, $studentId]);
$fee = $stmt->fetch();

if (!$fee) {
    die('Invoice not found or access denied.');
}

$pageTitle = 'Invoice #' . ($fee['receipt_no'] ?? $fee['fee_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= sanitize($pageTitle) ?> — <?= APP_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        body { background: #fff; font-family: Inter, sans-serif; padding: 2rem; }
        .invoice-box { max-width: 700px; margin: 0 auto; border: 1px solid #e5e7eb; padding: 2rem; border-radius: 12px; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print text-end mb-3">
        <button onclick="window.print()" class="btn btn-primary">Print Invoice</button>
    </div>
    <div class="invoice-box">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="mb-0"><?= APP_NAME ?></h2>
                <p class="text-muted mb-0">Fee Invoice</p>
            </div>
            <div class="text-end">
                <strong>Receipt:</strong> <?= sanitize($fee['receipt_no'] ?? 'N/A') ?><br>
                <strong>Date:</strong> <?= formatDate($fee['paid_date'] ?? $fee['created_at']) ?>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-6">
                <h6>Billed To</h6>
                <p class="mb-0"><strong><?= sanitize($fee['full_name']) ?></strong></p>
                <p class="mb-0 text-muted"><?= sanitize($fee['admission_no']) ?></p>
                <p class="mb-0">Class <?= sanitize($fee['class']) ?><?= $fee['section'] ? ' - ' . sanitize($fee['section']) : '' ?></p>
            </div>
            <div class="col-6 text-end">
                <h6>Status</h6>
                <?= statusBadge($fee['status'], 'fee') ?>
            </div>
        </div>
        <table class="table">
            <thead><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                <tr>
                    <td><?= sanitize($fee['fee_type']) ?></td>
                    <td class="text-end"><?= formatCurrency((float)$fee['amount']) ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr><th>Total</th><th class="text-end"><?= formatCurrency((float)$fee['amount']) ?></th></tr>
                <tr><td>Paid</td><td class="text-end"><?= formatCurrency((float)$fee['paid_amount']) ?></td></tr>
                <tr><th>Balance Due</th><th class="text-end"><?= formatCurrency(max(0, (float)$fee['amount'] - (float)$fee['paid_amount'])) ?></th></tr>
            </tfoot>
        </table>
        <?php if ($fee['payment_method']): ?>
        <p><strong>Payment Method:</strong> <?= sanitize($fee['payment_method']) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>

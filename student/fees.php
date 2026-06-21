<?php
require_once __DIR__ . '/../includes/auth_check_student.php';

$studentId = (int) $_SESSION['student_id'];

$stmt = $pdo->prepare('SELECT * FROM fees WHERE student_id = ? ORDER BY due_date DESC');
$stmt->execute([$studentId]);
$fees = $stmt->fetchAll();

$pageTitle = 'My Fees';
$activeNav = 'fees';
$showLayout = true;
$sidebarFile = 'sidebar_student.php';
include __DIR__ . '/../includes/header.php';
?>

<h4 class="mb-4">Fee & Payment History</h4>

<div class="card-panel">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr><th>Type</th><th>Amount</th><th>Paid</th><th>Due Date</th><th>Status</th><th>Invoice</th></tr>
            </thead>
            <tbody>
                <?php if (empty($fees)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No fee records yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($fees as $f): ?>
                    <tr class="<?= in_array($f['status'], ['pending','overdue'], true) ? 'row-highlight-warning' : '' ?>">
                        <td><?= sanitize($f['fee_type']) ?></td>
                        <td><?= formatCurrency((float)$f['amount']) ?></td>
                        <td><?= formatCurrency((float)$f['paid_amount']) ?></td>
                        <td><?= formatDate($f['due_date']) ?></td>
                        <td><?= statusBadge($f['status'], 'fee') ?></td>
                        <td>
                            <?php if ($f['status'] === 'paid' || (float)$f['paid_amount'] > 0): ?>
                                <a href="<?= BASE_URL ?>/student/invoice.php?id=<?= (int)$f['fee_id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-receipt"></i></a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

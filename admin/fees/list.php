<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$statusFilter = trim($_GET['status'] ?? '');
$studentFilter = (int) ($_GET['student_id'] ?? 0);
$dateFrom = $_GET['date_from'] ?? '';

$where = ['1=1'];
$params = [];

if ($statusFilter !== '') {
    $where[] = 'f.status = ?';
    $params[] = $statusFilter;
}
if ($studentFilter > 0) {
    $where[] = 'f.student_id = ?';
    $params[] = $studentFilter;
}
if ($dateFrom !== '') {
    $where[] = 'f.due_date >= ?';
    $params[] = $dateFrom;
}

$whereSql = implode(' AND ', $where);
$stmt = $pdo->prepare("SELECT f.*, s.full_name, s.admission_no FROM fees f JOIN students s ON s.student_id = f.student_id WHERE $whereSql ORDER BY f.due_date DESC");
$stmt->execute($params);
$fees = $stmt->fetchAll();

$studentStmt = $pdo->query("SELECT student_id, full_name FROM students WHERE status='active' ORDER BY full_name");
$students = $studentStmt->fetchAll();

$pageTitle = 'Fee Management';
$activeNav = 'fees';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="mb-0">Fee Records</h4>
    <a href="<?= BASE_URL ?>/admin/fees/add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Fee</a>
</div>

<div class="card-panel mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select">
                <option value="">All</option>
                <?php foreach ($students as $st): ?>
                    <option value="<?= (int)$st['student_id'] ?>" <?= $studentFilter === (int)$st['student_id'] ? 'selected' : '' ?>><?= sanitize($st['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <?php foreach (['paid','pending','partial','overdue'] as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Due From</label>
            <input type="date" name="date_from" class="form-control" value="<?= sanitize($dateFrom) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
        </div>
    </form>
</div>

<div class="card-panel">
    <div class="table-responsive">
        <table class="table table-hover data-table">
            <thead>
                <tr><th>Student</th><th>Type</th><th>Amount</th><th>Paid</th><th>Due Date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if (empty($fees)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No fee records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($fees as $f): ?>
                    <tr>
                        <td><?= sanitize($f['full_name']) ?><br><small class="text-muted"><?= sanitize($f['admission_no']) ?></small></td>
                        <td><?= sanitize($f['fee_type']) ?></td>
                        <td><?= formatCurrency((float)$f['amount']) ?></td>
                        <td><?= formatCurrency((float)$f['paid_amount']) ?></td>
                        <td><?= formatDate($f['due_date']) ?></td>
                        <td><?= statusBadge($f['status'], 'fee') ?></td>
                        <td class="table-actions">
                            <a href="<?= BASE_URL ?>/admin/fees/edit.php?id=<?= (int)$f['fee_id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="<?= BASE_URL ?>/admin/fees/invoice.php?id=<?= (int)$f['fee_id'] ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="bi bi-receipt"></i></a>
                            <form action="<?= BASE_URL ?>/admin/fees/delete_action.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this fee record?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="fee_id" value="<?= (int)$f['fee_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

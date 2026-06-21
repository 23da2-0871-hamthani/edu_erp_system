<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT f.*, s.full_name FROM fees f JOIN students s ON s.student_id = f.student_id WHERE f.fee_id = ?');
$stmt->execute([$id]);
$fee = $stmt->fetch();

if (!$fee) {
    flashMessage('error', 'Fee record not found.');
    redirect('/admin/fees/list.php');
}

$pageTitle = 'Edit Fee';
$activeNav = 'fees';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="<?= BASE_URL ?>/admin/fees/list.php" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Edit Fee — <?= sanitize($fee['full_name']) ?></h4>
</div>

<div class="card-panel">
    <form action="<?= BASE_URL ?>/admin/fees/edit_action.php" method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="fee_id" value="<?= (int)$fee['fee_id'] ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Fee Type</label>
                <input type="text" name="fee_type" class="form-control" required value="<?= sanitize($fee['fee_type']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Amount (₹)</label>
                <input type="number" name="amount" class="form-control" required min="0" step="0.01" value="<?= sanitize((string)$fee['amount']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Paid Amount (₹)</label>
                <input type="number" name="paid_amount" class="form-control" min="0" step="0.01" value="<?= sanitize((string)$fee['paid_amount']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control" required value="<?= sanitize($fee['due_date']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Paid Date</label>
                <input type="date" name="paid_date" class="form-control" value="<?= sanitize($fee['paid_date'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="">—</option>
                    <?php foreach (['Cash','UPI','Card','Bank Transfer','Cheque'] as $m): ?>
                        <option value="<?= $m ?>" <?= ($fee['payment_method'] ?? '') === $m ? 'selected' : '' ?>><?= $m ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Receipt No</label>
                <input type="text" name="receipt_no" class="form-control" value="<?= sanitize($fee['receipt_no'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Remarks</label>
                <input type="text" name="remarks" class="form-control" value="<?= sanitize($fee['remarks'] ?? '') ?>">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Fee</button>
            <a href="<?= BASE_URL ?>/admin/fees/list.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$studentStmt = $pdo->query("SELECT student_id, full_name, admission_no FROM students WHERE status='active' ORDER BY full_name");
$students = $studentStmt->fetchAll();

$pageTitle = 'Add Fee';
$activeNav = 'fees';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="<?= BASE_URL ?>/admin/fees/list.php" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Add Fee Record</h4>
</div>

<div class="card-panel">
    <form action="<?= BASE_URL ?>/admin/fees/add_action.php" method="POST">
        <?= csrfField() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Student <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select" required>
                    <option value="">Select Student</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= (int)$s['student_id'] ?>"><?= sanitize($s['full_name']) ?> (<?= sanitize($s['admission_no']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fee Type <span class="text-danger">*</span></label>
                <input type="text" name="fee_type" class="form-control" required placeholder="e.g. Tuition, Exam, Transport">
            </div>
            <div class="col-md-4">
                <label class="form-label">Amount (₹) <span class="text-danger">*</span></label>
                <input type="number" name="amount" class="form-control" required min="0" step="0.01">
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Remarks</label>
                <input type="text" name="remarks" class="form-control">
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save Fee</button>
            <a href="<?= BASE_URL ?>/admin/fees/list.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

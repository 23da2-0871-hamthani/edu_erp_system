<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    flashMessage('error', 'Student not found.');
    redirect('/admin/students/list.php');
}

$attPercent = getAttendancePercent($pdo, $id);
$attMonthPercent = getAttendancePercent($pdo, $id, date('Y-m'));

$feeStmt = $pdo->prepare("SELECT COUNT(*) AS total, SUM(amount - paid_amount) AS due FROM fees WHERE student_id = ? AND status != 'paid'");
$feeStmt->execute([$id]);
$feeSummary = $feeStmt->fetch();

$recentAtt = $pdo->prepare('SELECT * FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC LIMIT 5');
$recentAtt->execute([$id]);
$attendance = $recentAtt->fetchAll();

$recentFees = $pdo->prepare('SELECT * FROM fees WHERE student_id = ? ORDER BY created_at DESC LIMIT 5');
$recentFees->execute([$id]);
$fees = $recentFees->fetchAll();

$accountStmt = $pdo->prepare('SELECT user_id, username, status FROM users WHERE student_id = ?');
$accountStmt->execute([$id]);
$account = $accountStmt->fetch();

$pageTitle = $student['full_name'];
$activeNav = 'students';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-2">
    <div class="d-flex align-items-center">
        <a href="<?= BASE_URL ?>/admin/students/list.php" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h4 class="mb-0"><?= sanitize($student['full_name']) ?></h4>
            <small class="text-muted"><?= sanitize($student['admission_no']) ?></small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= BASE_URL ?>/admin/students/edit.php?id=<?= $id ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <a href="<?= BASE_URL ?>/admin/accounts/create_login.php?student_id=<?= $id ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-key me-1"></i><?= $account ? 'Manage Login' : 'Create Login' ?></a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card-panel text-center profile-card">
            <img src="<?= photoUrl($student['photo']) ?>" alt="Photo" class="profile-photo mb-3">
            <h5><?= sanitize($student['full_name']) ?></h5>
            <p class="text-muted mb-2">Class <?= sanitize($student['class']) ?><?= $student['section'] ? ' - ' . sanitize($student['section']) : '' ?></p>
            <?= statusBadge($student['status'], 'student') ?>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-panel">
            <h5 class="panel-title">Personal Details</h5>
            <div class="row g-3 detail-grid">
                <div class="col-md-6"><span class="detail-label">DOB</span><span><?= formatDate($student['dob']) ?></span></div>
                <div class="col-md-6"><span class="detail-label">Gender</span><span><?= sanitize($student['gender']) ?></span></div>
                <div class="col-md-6"><span class="detail-label">Contact</span><span><?= sanitize($student['contact_number'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Email</span><span><?= sanitize($student['email'] ?? '—') ?></span></div>
                <div class="col-12"><span class="detail-label">Address</span><span><?= sanitize($student['address'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Guardian</span><span><?= sanitize($student['guardian_name'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Guardian Contact</span><span><?= sanitize($student['guardian_contact'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Enrolled</span><span><?= formatDate($student['enrollment_date']) ?></span></div>
                <?php if ($account): ?>
                <div class="col-md-6"><span class="detail-label">Login Username</span><span><?= sanitize($account['username']) ?></span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-3" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#attTab">Attendance Summary</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#feeTab">Fee Summary</button></li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="attTab">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="mini-stat">Overall: <strong><?= $attPercent ?>%</strong></div></div>
            <div class="col-md-4"><div class="mini-stat">This Month: <strong><?= $attMonthPercent ?>%</strong></div></div>
        </div>
        <div class="card-panel">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
                    <tbody>
                        <?php if (empty($attendance)): ?>
                            <tr><td colspan="3" class="text-muted text-center">No attendance records yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($attendance as $a): ?>
                            <tr>
                                <td><?= formatDate($a['attendance_date']) ?></td>
                                <td><?= statusBadge($a['status'], 'attendance') ?></td>
                                <td><?= sanitize($a['remarks'] ?? '—') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="feeTab">
        <div class="mb-3 mini-stat">Total Due: <strong><?= formatCurrency((float)($feeSummary['due'] ?? 0)) ?></strong> (<?= (int)($feeSummary['total'] ?? 0) ?> unpaid records)</div>
        <div class="card-panel">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Type</th><th>Amount</th><th>Paid</th><th>Due Date</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if (empty($fees)): ?>
                            <tr><td colspan="5" class="text-muted text-center">No fee records yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($fees as $f): ?>
                            <tr>
                                <td><?= sanitize($f['fee_type']) ?></td>
                                <td><?= formatCurrency((float)$f['amount']) ?></td>
                                <td><?= formatCurrency((float)$f['paid_amount']) ?></td>
                                <td><?= formatDate($f['due_date']) ?></td>
                                <td><?= statusBadge($f['status'], 'fee') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

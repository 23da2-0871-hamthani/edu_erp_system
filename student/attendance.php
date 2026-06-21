<?php
require_once __DIR__ . '/../includes/auth_check_student.php';

$studentId = (int) $_SESSION['student_id'];
$month = $_GET['month'] ?? date('Y-m');

$attPercent = getAttendancePercent($pdo, $studentId, $month);

$stmt = $pdo->prepare("SELECT * FROM attendance WHERE student_id = ? AND DATE_FORMAT(attendance_date, '%Y-%m') = ? ORDER BY attendance_date DESC");
$stmt->execute([$studentId, $month]);
$records = $stmt->fetchAll();

$pageTitle = 'My Attendance';
$activeNav = 'attendance';
$showLayout = true;
$sidebarFile = 'sidebar_student.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="mb-0">Attendance History</h4>
    <form method="GET" class="d-flex gap-2">
        <input type="month" name="month" class="form-control" value="<?= sanitize($month) ?>">
        <button type="submit" class="btn btn-outline-primary">Filter</button>
    </form>
</div>

<div class="mini-stat mb-3">Attendance for <?= date('F Y', strtotime($month . '-01')) ?>: <strong><?= $attPercent ?>%</strong></div>

<div class="card-panel">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Date</th><th>Status</th><th>Remarks</th></tr></thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-4">No attendance records for this month.</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= formatDate($r['attendance_date']) ?></td>
                        <td><?= statusBadge($r['status'], 'attendance') ?></td>
                        <td><?= sanitize($r['remarks'] ?? '—') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

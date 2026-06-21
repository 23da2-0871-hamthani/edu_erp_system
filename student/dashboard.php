<?php
require_once __DIR__ . '/../includes/auth_check_student.php';

$studentId = (int) $_SESSION['student_id'];

$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    session_destroy();
    redirect('/auth/login.php');
}

$attPercent = getAttendancePercent($pdo, $studentId, date('Y-m'));

$feeStmt = $pdo->prepare("SELECT COALESCE(SUM(amount - paid_amount), 0) AS due FROM fees WHERE student_id = ? AND status != 'paid'");
$feeStmt->execute([$studentId]);
$totalDue = (float) $feeStmt->fetchColumn();

$lastPayStmt = $pdo->prepare("SELECT paid_date FROM fees WHERE student_id = ? AND paid_date IS NOT NULL ORDER BY paid_date DESC LIMIT 1");
$lastPayStmt->execute([$studentId]);
$lastPayment = $lastPayStmt->fetchColumn();

$pageTitle = 'My Dashboard';
$activeNav = 'dashboard';
$showLayout = true;
$sidebarFile = 'sidebar_student.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="welcome-card mb-4">
    <div class="d-flex align-items-center gap-3">
        <img src="<?= photoUrl($student['photo']) ?>" alt="Photo" class="welcome-avatar">
        <div>
            <h4 class="mb-1">Welcome, <?= sanitize($student['full_name']) ?>!</h4>
            <p class="text-muted mb-0">Class <?= sanitize($student['class']) ?><?= $student['section'] ? ' - ' . sanitize($student['section']) : '' ?> | <?= sanitize($student['admission_no']) ?></p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-teal"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-info">
                <h3><?= $attPercent ?>%</h3>
                <p>Attendance This Month</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-red"><i class="bi bi-wallet2"></i></div>
            <div class="stat-info">
                <h3><?= formatCurrency($totalDue) ?></h3>
                <p>Total Fees Due</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-green"><i class="bi bi-cash"></i></div>
            <div class="stat-info">
                <h3><?= $lastPayment ? formatDate($lastPayment) : '—' ?></h3>
                <p>Last Payment Date</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

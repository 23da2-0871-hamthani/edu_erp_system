<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$class = trim($_GET['class'] ?? '');
$studentId = (int) ($_GET['student_id'] ?? 0);
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';
$export = isset($_GET['export']);

$where = ['1=1'];
$params = [];

if ($class !== '') {
    $where[] = 's.class = ?';
    $params[] = $class;
}
if ($studentId > 0) {
    $where[] = 'a.student_id = ?';
    $params[] = $studentId;
}
if ($dateFrom !== '') {
    $where[] = 'a.attendance_date >= ?';
    $params[] = $dateFrom;
}
if ($dateTo !== '') {
    $where[] = 'a.attendance_date <= ?';
    $params[] = $dateTo;
}

$whereSql = implode(' AND ', $where);

$sql = "SELECT a.*, s.full_name, s.admission_no, s.class
    FROM attendance a
    JOIN students s ON s.student_id = a.student_id
    WHERE $whereSql
    ORDER BY a.attendance_date DESC, s.full_name";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();

if ($export) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'Admission No', 'Name', 'Class', 'Status', 'Remarks']);
    foreach ($records as $r) {
        fputcsv($out, [$r['attendance_date'], $r['admission_no'], $r['full_name'], $r['class'], $r['status'], $r['remarks']]);
    }
    fclose($out);
    exit;
}

// Summary stats
$summarySql = "SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN a.status IN ('present','late') THEN 1 ELSE 0 END) AS attended
    FROM attendance a JOIN students s ON s.student_id = a.student_id WHERE $whereSql";
$sumStmt = $pdo->prepare($summarySql);
$sumStmt->execute($params);
$summary = $sumStmt->fetch();
$attPercent = $summary['total'] > 0 ? round(($summary['attended'] / $summary['total']) * 100, 1) : 0;

$classStmt = $pdo->query("SELECT DISTINCT class FROM students ORDER BY class");
$classes = $classStmt->fetchAll(PDO::FETCH_COLUMN);
$studentStmt = $pdo->query("SELECT student_id, full_name, admission_no FROM students WHERE status='active' ORDER BY full_name");
$allStudents = $studentStmt->fetchAll();

$pageTitle = 'Attendance Reports';
$activeNav = 'attendance-reports';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';

$queryString = http_build_query(array_filter([
    'class' => $class,
    'student_id' => $studentId ?: null,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
]));
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="mb-0">Attendance Reports</h4>
    <?php if (!empty($records)): ?>
    <a href="<?= BASE_URL ?>/admin/attendance/reports.php?<?= $queryString ?>&export=1" class="btn btn-outline-secondary btn-sm"><i class="bi bi-download me-1"></i>Export CSV</a>
    <?php endif; ?>
</div>

<div class="card-panel mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Class</label>
            <select name="class" class="form-select">
                <option value="">All</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= sanitize($c) ?>" <?= $class === $c ? 'selected' : '' ?>><?= sanitize($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-select">
                <option value="">All</option>
                <?php foreach ($allStudents as $st): ?>
                    <option value="<?= (int)$st['student_id'] ?>" <?= $studentId === (int)$st['student_id'] ? 'selected' : '' ?>><?= sanitize($st['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">From</label>
            <input type="date" name="date_from" class="form-control" value="<?= sanitize($dateFrom) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">To</label>
            <input type="date" name="date_to" class="form-control" value="<?= sanitize($dateTo) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>
</div>

<div class="mini-stat mb-3">Overall Attendance: <strong><?= $attPercent ?>%</strong> (<?= (int)$summary['attended'] ?> / <?= (int)$summary['total'] ?> days)</div>

<div class="card-panel">
    <div class="table-responsive">
        <table class="table table-hover data-table">
            <thead>
                <tr><th>Date</th><th>Admission No</th><th>Name</th><th>Class</th><th>Status</th><th>Remarks</th></tr>
            </thead>
            <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No attendance records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= formatDate($r['attendance_date']) ?></td>
                        <td><?= sanitize($r['admission_no']) ?></td>
                        <td><?= sanitize($r['full_name']) ?></td>
                        <td><?= sanitize($r['class']) ?></td>
                        <td><?= statusBadge($r['status'], 'attendance') ?></td>
                        <td><?= sanitize($r['remarks'] ?? '—') ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

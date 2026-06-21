<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$class = trim($_GET['class'] ?? '');
$date = $_GET['date'] ?? date('Y-m-d');

$classStmt = $pdo->query("SELECT DISTINCT class FROM students WHERE status = 'active' ORDER BY class");
$classes = $classStmt->fetchAll(PDO::FETCH_COLUMN);

$students = [];
if ($class !== '') {
    $stmt = $pdo->prepare("SELECT s.*, a.status AS att_status, a.remarks AS att_remarks
        FROM students s
        LEFT JOIN attendance a ON a.student_id = s.student_id AND a.attendance_date = ?
        WHERE s.class = ? AND s.status = 'active'
        ORDER BY s.full_name");
    $stmt->execute([$date, $class]);
    $students = $stmt->fetchAll();
}

$pageTitle = 'Mark Attendance';
$activeNav = 'attendance';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="mb-0">Mark Attendance</h4>
</div>

<div class="card-panel mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Class</label>
            <select name="class" class="form-select" required>
                <option value="">Select Class</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= sanitize($c) ?>" <?= $class === $c ? 'selected' : '' ?>><?= sanitize($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= sanitize($date) ?>" max="<?= date('Y-m-d') ?>">
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-outline-primary w-100">Load Students</button>
        </div>
    </form>
</div>

<?php if ($class !== ''): ?>
<form action="<?= BASE_URL ?>/admin/attendance/mark_action.php" method="POST">
    <?= csrfField() ?>
    <input type="hidden" name="class" value="<?= sanitize($class) ?>">
    <input type="hidden" name="date" value="<?= sanitize($date) ?>">
    <div class="card-panel">
        <?php if (empty($students)): ?>
            <p class="text-muted text-center py-4">No active students in this class.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Admission No</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $s): ?>
                        <tr>
                            <td><?= sanitize($s['admission_no']) ?></td>
                            <td><?= sanitize($s['full_name']) ?></td>
                            <td>
                                <select name="status[<?= (int)$s['student_id'] ?>]" class="form-select form-select-sm att-select">
                                    <?php foreach (['present','absent','late','excused'] as $st): ?>
                                        <option value="<?= $st ?>" <?= ($s['att_status'] ?? 'present') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="remarks[<?= (int)$s['student_id'] ?>]" class="form-control form-control-sm" value="<?= sanitize($s['att_remarks'] ?? '') ?>" placeholder="Optional">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-check-lg me-1"></i>Save Attendance</button>
        <?php endif; ?>
    </div>
</form>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

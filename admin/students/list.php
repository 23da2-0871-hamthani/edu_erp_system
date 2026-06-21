<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$pageTitle = 'Students';
$activeNav = 'students';
$showLayout = true;

$search = trim($_GET['search'] ?? '');
$classFilter = trim($_GET['class'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = ['1=1'];
$params = [];

if ($search !== '') {
    $where[] = '(full_name LIKE ? OR admission_no LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($classFilter !== '') {
    $where[] = 'class = ?';
    $params[] = $classFilter;
}
if ($statusFilter !== '') {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
}

$whereSql = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE $whereSql");
$countStmt->execute($params);
$total = (int) $countStmt->fetchColumn();
$pagination = paginate($total, $perPage, $page);

$stmt = $pdo->prepare("SELECT * FROM students WHERE $whereSql ORDER BY created_at DESC LIMIT " . (int)$pagination['offset'] . ", " . (int)$perPage);
$stmt->execute($params);
$students = $stmt->fetchAll();

$classStmt = $pdo->query("SELECT DISTINCT class FROM students ORDER BY class");
$classes = $classStmt->fetchAll(PDO::FETCH_COLUMN);

$queryString = http_build_query(array_filter([
    'search' => $search,
    'class' => $classFilter,
    'status' => $statusFilter,
]));

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="mb-0">Student Records</h4>
    <a href="<?= BASE_URL ?>/admin/students/add.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Student</a>
</div>

<div class="card-panel mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name or admission no." value="<?= sanitize($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Class</label>
            <select name="class" class="form-select">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                    <option value="<?= sanitize($c) ?>" <?= $classFilter === $c ? 'selected' : '' ?>><?= sanitize($c) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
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
                <tr>
                    <th>Admission No</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No students found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?= sanitize($s['admission_no']) ?></td>
                        <td><?= sanitize($s['full_name']) ?></td>
                        <td><?= sanitize($s['class']) ?><?= $s['section'] ? ' - ' . sanitize($s['section']) : '' ?></td>
                        <td><?= sanitize($s['contact_number'] ?? '—') ?></td>
                        <td><?= statusBadge($s['status'], 'student') ?></td>
                        <td class="table-actions">
                            <a href="<?= BASE_URL ?>/admin/students/view.php?id=<?= (int)$s['student_id'] ?>" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= BASE_URL ?>/admin/students/edit.php?id=<?= (int)$s['student_id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="<?= BASE_URL ?>/admin/students/delete_action.php" method="POST" class="d-inline" onsubmit="return confirm('Delete this student permanently? All related records will be removed.');">
                                <?= csrfField() ?>
                                <input type="hidden" name="student_id" value="<?= (int)$s['student_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= renderPagination($pagination, BASE_URL . '/admin/students/list.php?' . $queryString . ($queryString ? '&' : '')) ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

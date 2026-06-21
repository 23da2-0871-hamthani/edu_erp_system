<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$studentId = (int) ($_GET['student_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    flashMessage('error', 'Student not found.');
    redirect('/admin/students/list.php');
}

$accountStmt = $pdo->prepare('SELECT user_id, username, status FROM users WHERE student_id = ?');
$accountStmt->execute([$studentId]);
$account = $accountStmt->fetch();

$credentials = $_SESSION['new_credentials'] ?? null;
unset($_SESSION['new_credentials']);

$pageTitle = 'Student Login Account';
$activeNav = 'students';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="<?= BASE_URL ?>/admin/students/view.php?id=<?= $studentId ?>" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Login Account — <?= sanitize($student['full_name']) ?></h4>
</div>

<?php if ($credentials): ?>
<div class="alert alert-success">
    <h5><i class="bi bi-check-circle me-2"></i>Credentials Generated</h5>
    <p class="mb-2">Share these credentials with the student. They will not be shown again.</p>
    <div class="credentials-box">
        <div><strong>Username:</strong> <code id="credUser"><?= sanitize($credentials['username']) ?></code></div>
        <div><strong>Password:</strong> <code id="credPass"><?= sanitize($credentials['password']) ?></code></div>
    </div>
    <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="copyCredentials()"><i class="bi bi-clipboard me-1"></i>Copy</button>
</div>
<?php endif; ?>

<div class="card-panel">
    <?php if ($account): ?>
        <p>Account exists for this student.</p>
        <dl class="row">
            <dt class="col-sm-3">Username</dt>
            <dd class="col-sm-9"><?= sanitize($account['username']) ?></dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9"><?= statusBadge($account['status'], 'student') ?></dd>
        </dl>
        <form action="<?= BASE_URL ?>/admin/accounts/create_login_action.php" method="POST" class="mt-3">
            <?= csrfField() ?>
            <input type="hidden" name="student_id" value="<?= $studentId ?>">
            <input type="hidden" name="action" value="reset">
            <button type="submit" class="btn btn-warning" onclick="return confirm('Reset password? New credentials will be shown once.');">
                <i class="bi bi-arrow-repeat me-1"></i>Reset Password
            </button>
        </form>
    <?php else: ?>
        <p class="text-muted">No login account exists for this student yet.</p>
        <form action="<?= BASE_URL ?>/admin/accounts/create_login_action.php" method="POST">
            <?= csrfField() ?>
            <input type="hidden" name="student_id" value="<?= $studentId ?>">
            <input type="hidden" name="action" value="create">
            <button type="submit" class="btn btn-primary"><i class="bi bi-key me-1"></i>Create Login Account</button>
        </form>
    <?php endif; ?>
</div>

<?php
$extraJs = '<script>
function copyCredentials() {
    const text = "Username: " + document.getElementById("credUser").textContent + "\\nPassword: " + document.getElementById("credPass").textContent;
    navigator.clipboard.writeText(text).then(() => alert("Credentials copied!"));
}
</script>';
include __DIR__ . '/../../includes/footer.php';
?>

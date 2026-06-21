<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        redirect('/admin/dashboard.php');
    }
    redirect('/student/dashboard.php');
}

$pageTitle = 'Login';
$bodyClass = 'auth-body';
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-mortarboard-fill"></i>
            <h1><?= APP_NAME ?></h1>
            <p class="text-muted">Student Management System</p>
        </div>
        <?php if (isset($_GET['timeout'])): ?>
            <div class="alert alert-warning">Session expired. Please login again.</div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= sanitize($_GET['error']) ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['logout'])): ?>
            <div class="alert alert-success">You have been logged out successfully.</div>
        <?php endif; ?>
        <form action="<?= BASE_URL ?>/auth/login_action.php" method="POST" class="auth-form" novalidate>
            <?= csrfField() ?>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autofocus>
                <label for="username">Username</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Sign In</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>

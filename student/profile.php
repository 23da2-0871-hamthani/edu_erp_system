<?php
require_once __DIR__ . '/../includes/auth_check_student.php';

$studentId = (int) $_SESSION['student_id'];

$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$studentId]);
$student = $stmt->fetch();

$userStmt = $pdo->prepare('SELECT * FROM users WHERE student_id = ? AND role = ? LIMIT 1');
$userStmt->execute([$studentId, 'student']);
$user = $userStmt->fetch();
$currentUsername = $user['username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        flashMessage('error', 'Invalid request.');
        redirect('/student/profile.php');
    }

    $username = trim($_POST['username'] ?? '');
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '') {
        flashMessage('error', 'Username cannot be empty.');
        redirect('/student/profile.php');
    }
    if ($currentPassword === '') {
        flashMessage('error', 'Current password is required to update login details.');
        redirect('/student/profile.php');
    }
    if (!$user || !password_verify($currentPassword, $user['password'])) {
        flashMessage('error', 'Current password is incorrect.');
        redirect('/student/profile.php');
    }

    $updates = [];
    $params = [];

    if ($username !== $currentUsername) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE username = ? AND user_id != ?');
        $check->execute([$username, $user['user_id']]);
        if ($check->fetch()) {
            flashMessage('error', 'That username is already taken.');
            redirect('/student/profile.php');
        }
        $updates[] = 'username = ?';
        $params[] = $username;
    }

    if ($newPassword !== '') {
        if ($newPassword !== $confirmPassword) {
            flashMessage('error', 'New password and confirmation do not match.');
            redirect('/student/profile.php');
        }
        if (strlen($newPassword) < 8) {
            flashMessage('error', 'New password must be at least 8 characters.');
            redirect('/student/profile.php');
        }
        $updates[] = 'password = ?';
        $params[] = password_hash($newPassword, PASSWORD_BCRYPT);
    }

    if (empty($updates)) {
        flashMessage('error', 'No changes detected.');
        redirect('/student/profile.php');
    }

    $params[] = $user['user_id'];
    $stmt = $pdo->prepare('UPDATE users SET ' . implode(', ', $updates) . ' WHERE user_id = ?');
    $stmt->execute($params);

    if ($username !== $currentUsername) {
        $_SESSION['username'] = $username;
        $currentUsername = $username;
    }

    flashMessage('success', 'Login details updated successfully.');
    redirect('/student/profile.php');
}

if (!$student) {
    session_destroy();
    redirect('/auth/login.php');
}

$pageTitle = 'My Profile';
$activeNav = 'profile';
$showLayout = true;
$sidebarFile = 'sidebar_student.php';
include __DIR__ . '/../includes/header.php';
?>

<div class="card-panel">
    <div class="row g-4">
        <div class="col-md-4 text-center">
            <img src="<?= photoUrl($student['photo']) ?>" alt="Photo" class="profile-photo mb-3">
            <h5><?= sanitize($student['full_name']) ?></h5>
            <?= statusBadge($student['status'], 'student') ?>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="panel-title mb-0">Personal Information</h5>
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#changeDetailsModal">
                    Change Details
                </button>
            </div>
            <div class="row g-3 detail-grid">
                <div class="col-md-6"><span class="detail-label">Admission No</span><span><?= sanitize($student['admission_no']) ?></span></div>
                <div class="col-md-6"><span class="detail-label">Date of Birth</span><span><?= formatDate($student['dob']) ?></span></div>
                <div class="col-md-6"><span class="detail-label">Gender</span><span><?= sanitize($student['gender']) ?></span></div>
                <div class="col-md-6"><span class="detail-label">Class</span><span><?= sanitize($student['class']) ?><?= $student['section'] ? ' - ' . sanitize($student['section']) : '' ?></span></div>
                <div class="col-md-6"><span class="detail-label">Contact</span><span><?= sanitize($student['contact_number'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Email</span><span><?= sanitize($student['email'] ?? '—') ?></span></div>
                <div class="col-12"><span class="detail-label">Address</span><span><?= sanitize($student['address'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Guardian</span><span><?= sanitize($student['guardian_name'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Guardian Contact</span><span><?= sanitize($student['guardian_contact'] ?? '—') ?></span></div>
                <div class="col-md-6"><span class="detail-label">Enrollment Date</span><span><?= formatDate($student['enrollment_date']) ?></span></div>
            </div>
        </div>
    </div>
</div>

<!-- Change Details Modal -->
<div class="modal fade" id="changeDetailsModal" tabindex="-1" aria-labelledby="changeDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="changeDetailsModalLabel">Change Login Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?= BASE_URL ?>/student/profile.php" class="row g-3" novalidate>
                    <?= csrfField() ?>
                    <div class="col-md-6">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?= sanitize($currentUsername) ?>" required>
                    </div>
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Enter current password" required>
                    </div>
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Leave blank to keep current password">
                    </div>
                    <div class="col-md-6">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Repeat new password">
                    </div>
                    <div class="col-12 text-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Login Details</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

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

$pageTitle = 'Edit Student';
$activeNav = 'students';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="<?= BASE_URL ?>/admin/students/list.php" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Edit Student</h4>
</div>

<div class="card-panel">
    <form action="<?= BASE_URL ?>/admin/students/edit_action.php" method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="student_id" value="<?= (int)$student['student_id'] ?>">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Admission No <span class="text-danger">*</span></label>
                <input type="text" name="admission_no" class="form-control" required value="<?= sanitize($student['admission_no']) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control" required value="<?= sanitize($student['full_name']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" name="dob" class="form-control" required value="<?= sanitize($student['dob']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                        <option value="<?= $g ?>" <?= $student['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <input type="text" name="class" class="form-control" required value="<?= sanitize($student['class']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Section</label>
                <input type="text" name="section" class="form-control" value="<?= sanitize($student['section'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="<?= sanitize($student['contact_number'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= sanitize($student['email'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                <input type="date" name="enrollment_date" class="form-control" required value="<?= sanitize($student['enrollment_date']) ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"><?= sanitize($student['address'] ?? '') ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control" value="<?= sanitize($student['guardian_name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Guardian Contact</label>
                <input type="text" name="guardian_contact" class="form-control" value="<?= sanitize($student['guardian_contact'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo</label>
                <?php if ($student['photo']): ?>
                    <div class="mb-2"><img src="<?= photoUrl($student['photo']) ?>" alt="Photo" class="student-thumb"></div>
                <?php endif; ?>
                <input type="file" name="photo" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" <?= $student['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $student['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="<?= BASE_URL ?>/admin/students/view.php?id=<?= (int)$student['student_id'] ?>" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

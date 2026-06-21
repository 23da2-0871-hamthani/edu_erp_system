<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

$pageTitle = 'Add Student';
$activeNav = 'students';
$showLayout = true;
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center mb-4">
    <a href="<?= BASE_URL ?>/admin/students/list.php" class="btn btn-link text-decoration-none p-0 me-3"><i class="bi bi-arrow-left"></i></a>
    <h4 class="mb-0">Add New Student</h4>
</div>

<div class="card-panel">
    <form action="<?= BASE_URL ?>/admin/students/add_action.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?= csrfField() ?>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Admission No <span class="text-danger">*</span></label>
                <input type="text" name="admission_no" class="form-control" required maxlength="20">
            </div>
            <div class="col-md-8">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="full_name" class="form-control" required maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                <input type="date" name="dob" class="form-control" required max="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Gender <span class="text-danger">*</span></label>
                <select name="gender" class="form-select" required>
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Class <span class="text-danger">*</span></label>
                <input type="text" name="class" class="form-control" required maxlength="20">
            </div>
            <div class="col-md-2">
                <label class="form-label">Section</label>
                <input type="text" name="section" class="form-control" maxlength="10">
            </div>
            <div class="col-md-4">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" maxlength="20">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                <input type="date" name="enrollment_date" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2"></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Guardian Name</label>
                <input type="text" name="guardian_name" class="form-control" maxlength="100">
            </div>
            <div class="col-md-6">
                <label class="form-label">Guardian Contact</label>
                <input type="text" name="guardian_contact" class="form-control" maxlength="20">
            </div>
            <div class="col-md-6">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small class="text-muted">Max 2MB. JPG, PNG, GIF, WebP.</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Save Student</button>
            <a href="<?= BASE_URL ?>/admin/students/list.php" class="btn btn-outline-secondary ms-2">Cancel</a>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

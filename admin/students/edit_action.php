<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/students/list.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/students/list.php');
}

$id = (int) ($_POST['student_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$existing = $stmt->fetch();

if (!$existing) {
    flashMessage('error', 'Student not found.');
    redirect('/admin/students/list.php');
}

$admissionNo = trim($_POST['admission_no'] ?? '');
$fullName = trim($_POST['full_name'] ?? '');
$dob = $_POST['dob'] ?? '';
$gender = $_POST['gender'] ?? '';
$class = trim($_POST['class'] ?? '');
$section = trim($_POST['section'] ?? '') ?: null;
$contact = trim($_POST['contact_number'] ?? '') ?: null;
$email = trim($_POST['email'] ?? '') ?: null;
$address = trim($_POST['address'] ?? '') ?: null;
$guardianName = trim($_POST['guardian_name'] ?? '') ?: null;
$guardianContact = trim($_POST['guardian_contact'] ?? '') ?: null;
$enrollmentDate = $_POST['enrollment_date'] ?? '';
$status = $_POST['status'] ?? 'active';

$errors = [];
if ($admissionNo === '') $errors[] = 'Admission number is required.';
if ($fullName === '') $errors[] = 'Full name is required.';
if (!$dob) $errors[] = 'Date of birth is required.';
if (!in_array($gender, ['Male', 'Female', 'Other'], true)) $errors[] = 'Gender is required.';
if ($class === '') $errors[] = 'Class is required.';
if ($email && !validateEmail($email)) $errors[] = 'Invalid email.';

$check = $pdo->prepare('SELECT student_id FROM students WHERE admission_no = ? AND student_id != ?');
$check->execute([$admissionNo, $id]);
if ($check->fetch()) {
    $errors[] = 'Admission number already in use.';
}

if ($errors) {
    flashMessage('error', implode(' ', $errors));
    redirect('/admin/students/edit.php?id=' . $id);
}

$photo = handlePhotoUpload($_FILES['photo'] ?? null);
if (!$photo) {
    $photo = $existing['photo'];
}

$stmt = $pdo->prepare('UPDATE students SET admission_no=?, full_name=?, dob=?, gender=?, class=?, section=?, contact_number=?, email=?, address=?, guardian_name=?, guardian_contact=?, enrollment_date=?, photo=?, status=? WHERE student_id=?');
$stmt->execute([$admissionNo, $fullName, $dob, $gender, $class, $section, $contact, $email, $address, $guardianName, $guardianContact, $enrollmentDate, $photo, $status, $id]);

logActivity($pdo, (int)$_SESSION['user_id'], "Updated student: $fullName ($admissionNo)");
flashMessage('success', 'Student updated successfully.');
redirect('/admin/students/view.php?id=' . $id);

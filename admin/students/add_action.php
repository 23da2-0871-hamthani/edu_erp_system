<?php
require_once __DIR__ . '/../../includes/auth_check_admin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/admin/students/add.php');
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashMessage('error', 'Invalid request.');
    redirect('/admin/students/add.php');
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
if (!$dob || strtotime($dob) >= time()) $errors[] = 'Valid date of birth is required.';
if (!in_array($gender, ['Male', 'Female', 'Other'], true)) $errors[] = 'Gender is required.';
if ($class === '') $errors[] = 'Class is required.';
if (!$enrollmentDate) $errors[] = 'Enrollment date is required.';
if ($email && !validateEmail($email)) $errors[] = 'Invalid email format.';
if (!in_array($status, ['active', 'inactive'], true)) $status = 'active';

$check = $pdo->prepare('SELECT student_id FROM students WHERE admission_no = ?');
$check->execute([$admissionNo]);
if ($check->fetch()) {
    $errors[] = 'Admission number already exists.';
}

if ($errors) {
    flashMessage('error', implode(' ', $errors));
    redirect('/admin/students/add.php');
}

$photo = handlePhotoUpload($_FILES['photo'] ?? null);

$stmt = $pdo->prepare('INSERT INTO students (admission_no, full_name, dob, gender, class, section, contact_number, email, address, guardian_name, guardian_contact, enrollment_date, photo, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$stmt->execute([$admissionNo, $fullName, $dob, $gender, $class, $section, $contact, $email, $address, $guardianName, $guardianContact, $enrollmentDate, $photo, $status]);

logActivity($pdo, (int)$_SESSION['user_id'], "Added student: $fullName ($admissionNo)");
flashMessage('success', 'Student added successfully.');
redirect('/admin/students/list.php');

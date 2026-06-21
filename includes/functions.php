<?php
/**
 * EduERP - Helper Functions
 */

require_once __DIR__ . '/../config/config.php';

function sanitize(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token ?? '');
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . sanitize(generateCsrfToken()) . '">';
}

function checkSessionTimeout(): void
{
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        redirect('/auth/login.php?timeout=1');
    }
    $_SESSION['last_activity'] = time();
}

function logActivity(PDO $pdo, int $userId, string $action): void
{
    $stmt = $pdo->prepare('INSERT INTO activity_log (user_id, action) VALUES (?, ?)');
    $stmt->execute([$userId, $action]);
}

function generateUsername(string $fullName, string $admissionNo): string
{
    $parts = preg_split('/\s+/', strtolower(trim($fullName)));
    $first = $parts[0] ?? 'student';
    $first = preg_replace('/[^a-z0-9]/', '', $first);
    $adm = preg_replace('/[^a-z0-9]/', '', strtolower($admissionNo));
    return $first . '.' . $adm;
}

function generatePassword(int $length = 10): string
{
    $chars = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789!@#$';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

function validateEmail(?string $email): bool
{
    return empty($email) || filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function flashMessage(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlashMessage(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function renderFlashMessage(): string
{
    $flash = getFlashMessage();
    if (!$flash) {
        return '';
    }
    $type = $flash['type'] === 'error' ? 'danger' : $flash['type'];
    return '<div class="alert alert-' . sanitize($type) . ' alert-dismissible fade show" role="alert">'
        . sanitize($flash['message'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

function statusBadge(string $status, string $type = 'fee'): string
{
    $classes = [
        'fee' => [
            'paid'    => 'badge-paid',
            'pending' => 'badge-pending',
            'partial' => 'badge-partial',
            'overdue' => 'badge-overdue',
        ],
        'attendance' => [
            'present' => 'badge-paid',
            'absent'  => 'badge-overdue',
            'late'    => 'badge-partial',
            'excused' => 'badge-neutral',
        ],
        'student' => [
            'active'   => 'badge-paid',
            'inactive' => 'badge-neutral',
        ],
    ];
    $map = $classes[$type] ?? $classes['fee'];
    $class = $map[$status] ?? 'badge-neutral';
    return '<span class="status-badge ' . $class . '">' . sanitize(ucfirst($status)) . '</span>';
}

function computeFeeStatus(float $amount, float $paidAmount, string $dueDate): string
{
    if ($paidAmount >= $amount) {
        return 'paid';
    }
    if ($paidAmount > 0) {
        return 'partial';
    }
    if (strtotime($dueDate) < strtotime('today')) {
        return 'overdue';
    }
    return 'pending';
}

function formatCurrency(float $amount): string
{
    return '₹' . number_format($amount, 2);
}

function formatDate(?string $date): string
{
    if (!$date) {
        return '—';
    }
    return date('d M Y', strtotime($date));
}

function getAttendancePercent(PDO $pdo, int $studentId, ?string $month = null): float
{
    $sql = "SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) AS attended
        FROM attendance WHERE student_id = ?";
    $params = [$studentId];

    if ($month) {
        $sql .= " AND DATE_FORMAT(attendance_date, '%Y-%m') = ?";
        $params[] = $month;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();

    if (!$row || $row['total'] == 0) {
        return 0;
    }
    return round(($row['attended'] / $row['total']) * 100, 1);
}

function handlePhotoUpload(?array $file): ?string
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > UPLOAD_MAX_SIZE) {
        return null;
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
        return null;
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('student_', true) . '.' . strtolower($ext);
    $dest = UPLOAD_DIR . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return 'uploads/' . $filename;
    }
    return null;
}

function photoUrl(?string $photo): string
{
    if ($photo) {
        return BASE_URL . '/assets/images/' . $photo;
    }
    return BASE_URL . '/assets/images/default-avatar.svg';
}

function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
    ];
}

function renderPagination(array $pagination, string $baseUrl): string
{
    if ($pagination['total_pages'] <= 1) {
        return '';
    }
    $html = '<nav><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i === $pagination['current'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . sanitize($baseUrl . '&page=' . $i) . '">' . $i . '</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

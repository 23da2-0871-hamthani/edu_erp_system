<?php
/**
 * EduERP - Site Configuration
 */

define('APP_NAME', 'EduERP');
define('APP_VERSION', '1.0.0');

// Adjust if your XAMPP path differs
define('BASE_URL', '/ERP Project');

define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
define('UPLOAD_DIR', __DIR__ . '/../assets/images/uploads/');
define('UPLOAD_MAX_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

date_default_timezone_set('Asia/Kolkata');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

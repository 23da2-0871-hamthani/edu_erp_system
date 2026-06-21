<?php
if (!defined('APP_NAME')) {
    require_once __DIR__ . '/../config/config.php';
}
$pageTitle = $pageTitle ?? APP_NAME;
$extraCss = $extraCss ?? '';
$extraJs = $extraJs ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle) ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <?= $extraCss ?>
</head>
<body class="<?= $bodyClass ?? 'app-body' ?>">
<?php if (!empty($showLayout)): ?>
<div class="app-wrapper">
    <?php include __DIR__ . '/' . ($sidebarFile ?? 'sidebar_admin.php'); ?>
    <div class="main-content">
        <nav class="top-navbar">
            <button class="btn btn-link sidebar-toggle d-lg-none" id="sidebarToggle" type="button">
                <i class="bi bi-list"></i>
            </button>
            <div class="navbar-title d-none d-md-block"><?= sanitize($pageTitle) ?></div>
            <div class="navbar-user dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <span class="ms-2 d-none d-sm-inline"><?= sanitize($_SESSION['username'] ?? 'User') ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><span class="dropdown-item-text text-muted small"><?= sanitize(ucfirst($_SESSION['role'] ?? '')) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </nav>
        <main class="content-area">
            <?= renderFlashMessage() ?>
<?php endif; ?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-mortarboard-fill"></i>
        <span><?= APP_NAME ?></span>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/student/dashboard.php" class="nav-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>/student/profile.php" class="nav-link <?= ($activeNav ?? '') === 'profile' ? 'active' : '' ?>">
            <i class="bi bi-person"></i><span>My Profile</span>
        </a>
        <a href="<?= BASE_URL ?>/student/attendance.php" class="nav-link <?= ($activeNav ?? '') === 'attendance' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i><span>Attendance</span>
        </a>
        <a href="<?= BASE_URL ?>/student/fees.php" class="nav-link <?= ($activeNav ?? '') === 'fees' ? 'active' : '' ?>">
            <i class="bi bi-currency-rupee"></i><span>Fees</span>
        </a>
    </nav>
</aside>

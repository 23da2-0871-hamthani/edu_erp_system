<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="bi bi-mortarboard-fill"></i>
        <span><?= APP_NAME ?></span>
    </div>
    <nav class="sidebar-nav">
        <a href="<?= BASE_URL ?>/admin/dashboard.php" class="nav-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/students/list.php" class="nav-link <?= ($activeNav ?? '') === 'students' ? 'active' : '' ?>">
            <i class="bi bi-people"></i><span>Students</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/attendance/mark.php" class="nav-link <?= ($activeNav ?? '') === 'attendance' ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i><span>Attendance</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/attendance/reports.php" class="nav-link <?= ($activeNav ?? '') === 'attendance-reports' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart"></i><span>Attendance Reports</span>
        </a>
        <a href="<?= BASE_URL ?>/admin/fees/list.php" class="nav-link <?= ($activeNav ?? '') === 'fees' ? 'active' : '' ?>">
            <i class="bi bi-currency-rupee"></i><span>Fees</span>
        </a>
    </nav>
</aside>

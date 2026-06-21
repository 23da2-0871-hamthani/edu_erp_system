<?php
require_once __DIR__ . '/../includes/auth_check_admin.php';

$pageTitle = 'Admin Dashboard';
$activeNav = 'dashboard';
$showLayout = true;
include __DIR__ . '/../includes/header.php';

// Total students
$stmt = $pdo->query("SELECT COUNT(*) FROM students WHERE status = 'active'");
$totalStudents = (int) $stmt->fetchColumn();

// Today's attendance %
$stmt = $pdo->prepare("SELECT 
    COUNT(*) AS total,
    SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) AS attended
    FROM attendance WHERE attendance_date = CURDATE()");
$stmt->execute();
$todayAtt = $stmt->fetch();
$todayAttPercent = $todayAtt['total'] > 0 ? round(($todayAtt['attended'] / $todayAtt['total']) * 100, 1) : 0;

// Fees collected this month
$stmt = $pdo->prepare("SELECT COALESCE(SUM(paid_amount), 0) FROM fees WHERE MONTH(paid_date) = MONTH(CURDATE()) AND YEAR(paid_date) = YEAR(CURDATE())");
$stmt->execute();
$feesCollected = (float) $stmt->fetchColumn();

// Pending dues count
$stmt = $pdo->query("SELECT COUNT(*) FROM fees WHERE status IN ('pending','partial','overdue')");
$pendingDues = (int) $stmt->fetchColumn();

// Attendance trend last 7 days
$stmt = $pdo->query("SELECT attendance_date,
    COUNT(*) AS total,
    SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) AS attended
    FROM attendance
    WHERE attendance_date >= CURDATE() - INTERVAL 6 DAY
    GROUP BY attendance_date
    ORDER BY attendance_date");
$attTrend = $stmt->fetchAll();
$attLabels = [];
$attData = [];
foreach ($attTrend as $row) {
    $attLabels[] = date('D', strtotime($row['attendance_date']));
    $attData[] = $row['total'] > 0 ? round(($row['attended'] / $row['total']) * 100, 1) : 0;
}

// Fee status breakdown
$stmt = $pdo->query("SELECT status, COUNT(*) AS cnt FROM fees GROUP BY status");
$feeBreakdown = $stmt->fetchAll();
$feeLabels = [];
$feeData = [];
$feeColors = ['paid' => '#10B981', 'pending' => '#F59E0B', 'partial' => '#6366F1', 'overdue' => '#EF4444'];
$feeChartColors = [];
foreach ($feeBreakdown as $row) {
    $feeLabels[] = ucfirst($row['status']);
    $feeData[] = (int) $row['cnt'];
    $feeChartColors[] = $feeColors[$row['status']] ?? '#94A3B8';
}
?>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-indigo"><i class="bi bi-people"></i></div>
            <div class="stat-info">
                <h3><?= $totalStudents ?></h3>
                <p>Total Students</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-teal"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-info">
                <h3><?= $todayAttPercent ?>%</h3>
                <p>Today's Attendance</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-green"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-info">
                <h3><?= formatCurrency($feesCollected) ?></h3>
                <p>Fees Collected (Month)</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon bg-red"><i class="bi bi-exclamation-circle"></i></div>
            <div class="stat-info">
                <h3><?= $pendingDues ?></h3>
                <p>Pending Dues</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-panel">
            <h5 class="panel-title">Attendance Trend (Last 7 Days)</h5>
            <canvas id="attendanceChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-panel">
            <h5 class="panel-title">Fee Status Breakdown</h5>
            <canvas id="feeChart" height="180"></canvas>
        </div>
    </div>
</div>

<?php
$extraJs = '<script>
document.addEventListener("DOMContentLoaded", function() {
    new Chart(document.getElementById("attendanceChart"), {
        type: "bar",
        data: {
            labels: ' . json_encode($attLabels) . ',
            datasets: [{
                label: "Attendance %",
                data: ' . json_encode($attData) . ',
                backgroundColor: "#4F46E5",
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + "%" } } }
        }
    });
    new Chart(document.getElementById("feeChart"), {
        type: "doughnut",
        data: {
            labels: ' . json_encode($feeLabels) . ',
            datasets: [{
                data: ' . json_encode($feeData) . ',
                backgroundColor: ' . json_encode($feeChartColors) . ',
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: "bottom" } }
        }
    });
});
</script>';
include __DIR__ . '/../includes/footer.php';
?>

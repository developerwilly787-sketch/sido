<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

// Fetch active loans report (needed for both CSV and Page)
$stmt = $pdo->query("SELECT l.*, e.business_name, u.full_name as owner_name, 
                    (SELECT SUM(amount_paid) FROM repayments WHERE loan_id = l.id) as paid_amount
                    FROM loans l 
                    JOIN entrepreneurs e ON l.entrepreneur_id = e.id 
                    JOIN users u ON e.user_id = u.id 
                    WHERE l.status = 'active' OR l.status = 'defaulted'
                    ORDER BY l.application_date DESC");
$active_loans_report = $stmt->fetchAll();

// Export logic - MUST BE BEFORE ANY HTML OUTPUT
if (isset($_GET['export'])) {
    if ($_GET['export'] == 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="sido_loans_report.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Loan ID', 'SME Name', 'Amount', 'Interest %', 'Tenure', 'Total Paid', 'Balance', 'Status']);
        foreach ($active_loans_report as $row) {
            $paid = $row['paid_amount'] ?: 0;
            $total_due = $row['amount'] + ($row['amount'] * $row['interest_rate'] / 100 * $row['tenure_months']);
            fputcsv($output, [
                $row['id'], 
                $row['business_name'], 
                $row['amount'], 
                $row['interest_rate'], 
                $row['tenure_months'], 
                $paid, 
                max(0, $total_due - $paid),
                $row['status']
            ]);
        }
        fclose($output);
        logAction("Exported CSV Report", "Reports", "Active/Defaulted Loans");
        exit();
    } elseif ($_GET['export'] == 'db_backup') {
        // Simple SQL Export Simulation
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="sido_backup_'.date('Ymd_His').'.sql"');
        
        echo "-- SIDO Management System Database Backup\n";
        echo "-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        
        $tables = ['users', 'entrepreneurs', 'loans', 'repayments', 'products', 'trainings', 'training_participants', 'notifications', 'audit_logs'];
        
        foreach ($tables as $table) {
            echo "-- Table: $table\n";
            $stmt = $pdo->query("SELECT * FROM $table");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $row) {
                $keys = array_keys($row);
                $values = array_values($row);
                $valStr = implode("', '", array_map(function($v) { return addslashes($v); }, $values));
                echo "INSERT INTO $table (".implode(", ", $keys).") VALUES ('$valStr');\n";
            }
            echo "\n";
        }
        logAction("Database Backup Downloaded", "Reports", "Full System Backup");
        exit();
    }
}

require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// --- DATA FOR CHARTS ---

// 1. Loan Status Distribution
$loan_status_query = $pdo->query("SELECT status, COUNT(*) as count FROM loans GROUP BY status")->fetchAll();
$status_labels = [];
$status_counts = [];
foreach ($loan_status_query as $row) {
    $status_labels[] = ucfirst($row['status']);
    $status_counts[] = $row['count'];
}

// 2. Business Categories Distribution
$business_type_query = $pdo->query("SELECT business_type, COUNT(*) as count FROM entrepreneurs GROUP BY business_type")->fetchAll();
$type_labels = [];
$type_counts = [];
foreach ($business_type_query as $row) {
    $type_labels[] = $row['business_type'] ?: 'Unknown';
    $type_counts[] = $row['count'];
}

// 3. Monthly Repayment Trend (Last 6 Months)
$monthly_repayments = $pdo->query("SELECT DATE_FORMAT(payment_date, '%b %Y') as month, SUM(amount_paid) as total FROM repayments GROUP BY LAST_DAY(payment_date) ORDER BY LAST_DAY(payment_date) DESC LIMIT 6")->fetchAll();
$monthly_repayments = array_reverse($monthly_repayments);
$trend_labels = [];
$trend_data = [];
foreach ($monthly_repayments as $row) {
    $trend_labels[] = $row['month'];
    $trend_data[] = $row['total'];
}

// Fetch overall stats
$total_loans = $pdo->query("SELECT SUM(amount) FROM loans")->fetchColumn() ?: 0;
$total_repaid = $pdo->query("SELECT SUM(amount_paid) FROM repayments")->fetchColumn() ?: 0;
$total_entrepreneurs = $pdo->query("SELECT COUNT(*) FROM entrepreneurs")->fetchColumn() ?: 0;
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() ?: 0;
?>

<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h2>Reports & Analytics</h2>
        <div class="btn-group">
            <a href="index.php?export=csv" class="btn btn-outline-success"><i class="fas fa-file-csv me-2"></i> Export CSV</a>
            <button onclick="window.print()" class="btn btn-outline-primary"><i class="fas fa-print me-2"></i> Print PDF</button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white p-3">
                <small class="opacity-75">Cumulative Loan Value</small>
                <h4 class="mb-0 fw-bold"><?php echo number_format($total_loans); ?> <?php echo CURRENCY; ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white p-3">
                <small class="opacity-75">Cumulative Repayments</small>
                <h4 class="mb-0 fw-bold"><?php echo number_format($total_repaid); ?> <?php echo CURRENCY; ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-info text-white p-3">
                <small class="opacity-75">Total SME Members</small>
                <h4 class="mb-0 fw-bold"><?php echo number_format($total_entrepreneurs); ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-dark p-3">
                <small class="opacity-75">Listed Marketplace Products</small>
                <h4 class="mb-0 fw-bold"><?php echo number_format($total_products); ?></h4>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <!-- Monthly Repayment Trend Chart (High-end Area Chart) -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-dark-card overflow-hidden">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-wave-square me-2 text-warning"></i> Collection Dynamics & Performance</h5>
                </div>
                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gauge Chart (Performance) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-dark-card h-100">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-tachometer-alt me-2 text-warning"></i> Repayment Rate</h5>
                </div>
                <div class="card-body text-center d-flex flex-column justify-content-center">
                    <div style="height: 200px;">
                        <canvas id="gaugeChart"></canvas>
                    </div>
                    <?php 
                        $rate = $total_loans > 0 ? ($total_repaid / ($total_loans * 1.05) * 100) : 0; 
                    ?>
                    <h2 class="text-warning fw-bold mt-2"><?php echo number_format($rate, 1); ?>%</h2>
                    <p class="text-muted small">Current Portfolio Health</p>
                </div>
            </div>
        </div>

        <!-- Radar Chart (Loan Distribution) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-dark-card h-100">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-spider me-2 text-info"></i> Portfolio Spread</h5>
                </div>
                <div class="card-body">
                    <div style="height: 250px;">
                        <canvas id="radarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Doughnut Chart (Status) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-dark-card h-100">
                <div class="card-header bg-transparent py-3 border-0">
                    <h5 class="mb-0 fw-bold text-white"><i class="fas fa-chart-pie me-2 text-success"></i> Loan Status</h5>
                </div>
                <div class="card-body">
                    <div style="height: 250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Active & Defaulted Loans Report</h5>
            <span class="badge bg-secondary">Showing All Active Portfolios</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>SME / Owner</th>
                            <th>Principal</th>
                            <th>Interest Rate</th>
                            <th>Tenure</th>
                            <th>Total Repaid</th>
                            <th>Outstanding Balance</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($active_loans_report as $row): 
                            $paid = $row['paid_amount'] ?: 0;
                            $total_due = $row['amount'] + ($row['amount'] * $row['interest_rate'] / 100 * $row['tenure_months']);
                            $balance = max(0, $total_due - $paid);
                        ?>
                            <tr>
                                <td>
                                    <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($row['business_name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($row['owner_name']); ?></small>
                                </td>
                                <td><?php echo number_format($row['amount']); ?></td>
                                <td><?php echo $row['interest_rate']; ?>%</td>
                                <td><?php echo $row['tenure_months']; ?> Mos</td>
                                <td class="text-success"><?php echo number_format($paid); ?></td>
                                <td class="text-danger fw-bold"><?php echo number_format($balance); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($row['status'] == 'active' ? 'success' : 'danger'); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($active_loans_report)): ?>
                            <tr><td colspan="7" class="text-center py-5">No active loans found in the system.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = true; // Forcing dark style for these charts as per image
    const textColor = '#9ca3af';
    const gridColor = 'rgba(255, 255, 255, 0.05)';

    // 1. Monthly Repayment Trend (High-end Area Chart)
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    const gradient = trendCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(245, 158, 11, 0.4)'); // Amber
    gradient.addColorStop(1, 'rgba(245, 158, 11, 0)');

    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($trend_labels); ?>,
            datasets: [{
                label: 'Collection Performance',
                data: <?php echo json_encode($trend_data); ?>,
                borderColor: '#f59e0b', // Amber
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 6,
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: 'rgba(255,255,255,0.1)',
                pointBorderWidth: 10,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { 
                    grid: { display: false },
                    ticks: { color: textColor, font: { size: 11 } }
                },
                y: { 
                    grid: { color: gridColor, borderDash: [5, 5] },
                    ticks: { color: textColor, font: { size: 11 } }
                }
            }
        }
    });

    // 2. Gauge Chart (Doughnut as Gauge)
    new Chart(document.getElementById('gaugeChart'), {
        type: 'doughnut',
        data: {
            labels: ['Repaid', 'Outstanding'],
            datasets: [{
                data: [<?php echo $total_repaid; ?>, <?php echo max(0, ($total_loans * 1.05) - $total_repaid); ?>],
                backgroundColor: ['#f59e0b', '#2d3446'],
                borderWidth: 0,
                circumference: 180,
                rotation: 270,
                cutout: '85%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // 3. Radar Chart (Portfolio Spread)
    new Chart(document.getElementById('radarChart'), {
        type: 'radar',
        data: {
            labels: <?php echo json_encode($status_labels); ?>,
            datasets: [{
                label: 'Portfolio Distribution',
                data: <?php echo json_encode($status_counts); ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                borderColor: '#3b82f6',
                borderWidth: 2,
                pointBackgroundColor: '#3b82f6',
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                r: {
                    angleLines: { color: gridColor },
                    grid: { color: gridColor },
                    pointLabels: { color: textColor, font: { size: 10 } },
                    ticks: { display: false }
                }
            },
            plugins: { legend: { display: false } }
        }
    });

    // 4. Loan Status (Doughnut)
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($status_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($status_counts); ?>,
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#3b82f6', '#8b5cf6'],
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: textColor, padding: 20, font: { size: 11 } }
                }
            },
            cutout: '70%'
        }
    });
});
</script>

<?php require_once '../includes/footer.php'; ?>

<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Role-Based Logic
if (isStaff()) {
    // STAFF / ADMIN DASHBOARD
    // Fetch summary stats
    $total_smes = $pdo->query("SELECT COUNT(*) FROM entrepreneurs")->fetchColumn();
    $active_loans = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'active'")->fetchColumn();
    $pending_approvals = $pdo->query("SELECT COUNT(*) FROM loans WHERE status = 'pending'")->fetchColumn();
    $total_repayments = $pdo->query("SELECT SUM(amount_paid) FROM repayments")->fetchColumn() ?: 0;

    // Fetch data for Chart.js (Loans by Status)
    $loan_status_data = $pdo->query("SELECT status, COUNT(*) as count FROM loans GROUP BY status")->fetchAll();
    $status_labels = [];
    $status_counts = [];
    foreach ($loan_status_data as $row) {
        $status_labels[] = ucfirst($row['status']);
        $status_counts[] = $row['count'];
    }

    // Fetch monthly repayments for chart
    $monthly_repayments = $pdo->query("SELECT DATE_FORMAT(payment_date, '%b') as month, SUM(amount_paid) as total FROM repayments GROUP BY MONTH(payment_date) ORDER BY payment_date LIMIT 6")->fetchAll();
    $month_labels = [];
    $month_totals = [];
    foreach ($monthly_repayments as $row) {
        $month_labels[] = $row['month'];
        $month_totals[] = $row['total'];
    }

    // Handle Manual Notification
    $msg_status = '';
    if (isset($_GET['notify_loan_id'])) {
        $nid = $_GET['notify_loan_id'];
        $stmt = $pdo->prepare("SELECT l.id, e.business_name, e.phone, e.user_id 
                                FROM loans l JOIN entrepreneurs e ON l.entrepreneur_id = e.id 
                                WHERE l.id = ?");
        $stmt->execute([$nid]);
        $target = $stmt->fetch();
        if ($target) {
            $msg = "KIKUMBUSHO: Habari " . $target['business_name'] . ", unaaswa kufanya marejesho ya mkopo wako mapema ili kuepuka usumbufu wa kisheria. Asante - SIDO.";
            sendNotification($target['user_id'], $target['phone'], $msg, 'reminder');
            $msg_status = "Ujumbe wa kikumbusho umetumwa kwa " . $target['business_name'];
        }
    }
?>

<div class="container-fluid">
    <?php if ($msg_status): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $msg_status; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <!-- Stat Cards -->
        <div class="col-md-3">
            <div class="stat-card bg-gradient-smes">
                <i class="fas fa-users card-icon"></i>
                <h5>Total SMEs</h5>
                <h3><?php echo number_format($total_smes); ?></h3>
                <p><i class="fas fa-chart-line me-1"></i> Registered Businesses</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-gradient-loans">
                <i class="fas fa-hand-holding-usd card-icon"></i>
                <h5>Active Loans</h5>
                <h3><?php echo number_format($active_loans); ?></h3>
                <p><i class="fas fa-check-circle me-1"></i> Disbursed Loans</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-gradient-pending">
                <i class="fas fa-clock card-icon"></i>
                <h5>Pending Approvals</h5>
                <h3><?php echo number_format($pending_approvals); ?></h3>
                <p><i class="fas fa-exclamation-circle me-1"></i> Awaiting Review</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card bg-gradient-collections">
                <i class="fas fa-coins card-icon"></i>
                <h5>Total Collections</h5>
                <h3><?php echo number_format($total_repayments); ?> <small class="fs-6"><?php echo CURRENCY; ?></small></h3>
                <p><i class="fas fa-wallet me-1"></i> Repayments Received</p>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-chart-line me-2 text-primary"></i> Repayment Trends</span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border" type="button">Last 6 Months</button>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="repaymentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="fas fa-chart-pie me-2 text-success"></i> Loan Distribution
                </div>
                <div class="card-body d-flex align-items-center">
                    <div style="height: 300px; width: 100%;">
                        <canvas id="loanStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity & Alerts Row -->
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-bell me-2 text-danger"></i> Critical Alerts</span>
                    <a href="#" class="text-decoration-none small">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Entity</th>
                                    <th>Alert Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Fetch real overdue alerts
                                $overdue_loans = $pdo->query("SELECT l.id, e.business_name, l.amount 
                                                            FROM loans l 
                                                            JOIN entrepreneurs e ON l.entrepreneur_id = e.id 
                                                            WHERE l.status = 'active' 
                                                            AND l.id NOT IN (SELECT loan_id FROM repayments WHERE payment_date >= DATE_SUB(CURRENT_DATE, INTERVAL 30 DAY))
                                                            LIMIT 5")->fetchAll();
                                
                                foreach ($overdue_loans as $alert):
                                ?>
                                <tr>
                                    <td><?php echo date('M d, Y'); ?></td>
                                    <td><strong><?php echo htmlspecialchars($alert['business_name']); ?></strong></td>
                                    <td><span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> Overdue</span></td>
                                    <td><span class="badge bg-danger-subtle text-danger border border-danger-subtle">Payment Late</span></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?php echo BASE_URL; ?>modules/loans/repayment.php?loan_id=<?php echo $alert['id']; ?>" class="btn btn-sm btn-outline-primary py-1 px-3">Record</a>
                                            <a href="index.php?notify_loan_id=<?php echo $alert['id']; ?>" class="btn btn-sm btn-outline-danger py-1 px-3"><i class="fas fa-paper-plane me-1"></i> Notify</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>

                                <?php
                                // Fetch pending registrations
                                $pending_reg = $pdo->query("SELECT business_name, created_at FROM entrepreneurs WHERE verification_status = 'pending' LIMIT 3")->fetchAll();
                                foreach ($pending_reg as $reg):
                                ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($reg['created_at'])); ?></td>
                                    <td><strong><?php echo htmlspecialchars($reg['business_name']); ?></strong></td>
                                    <td><i class="fas fa-user-plus me-1 text-warning"></i> Registration</td>
                                    <td><span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span></td>
                                    <td><a href="<?php echo BASE_URL; ?>modules/entrepreneurs/index.php" class="btn btn-sm btn-outline-primary py-1 px-3">Review</a></td>
                                </tr>
                                <?php endforeach; ?>

                                <?php if (empty($overdue_loans) && empty($pending_reg)): ?>
                                    <tr><td colspan="5" class="text-center py-4 text-muted">No critical alerts at the moment.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-history me-2 text-info"></i> Recent Activity
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item py-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold">Loan Approved</h6>
                                <small class="text-muted">2h ago</small>
                            </div>
                            <p class="mb-1 small text-muted">Loan #1025 approved for "Metal Works Ltd".</p>
                        </div>
                        <div class="list-group-item py-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold">New Payment</h6>
                                <small class="text-muted">5h ago</small>
                            </div>
                            <p class="mb-1 small text-muted">TZS 150,000 received via M-Pesa from "John Doe".</p>
                        </div>
                        <div class="list-group-item py-3">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1 fw-bold">Training Created</h6>
                                <small class="text-muted">Yesterday</small>
                            </div>
                            <p class="mb-1 small text-muted">"Digital Marketing" workshop scheduled for April.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const textColor = isDark ? '#9ca3af' : '#6b7280';
    const gridColor = isDark ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)';

    // Common options
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: { color: textColor }
            }
        },
        scales: {
            x: { 
                grid: { display: false },
                ticks: { color: textColor }
            },
            y: { 
                grid: { color: gridColor },
                ticks: { color: textColor }
            }
        }
    };

    // Loan Status Chart - Refined Doughnut
    const statusCtx = document.getElementById('loanStatusChart').getContext('2d');
    new Chart(statusCtx, {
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
                    labels: { color: textColor, padding: 20 }
                }
            },
            cutout: '70%'
        }
    });

    // Repayment Chart - Modern Area Chart with Gradient
    const repayCtx = document.getElementById('repaymentChart').getContext('2d');
    const gradient = repayCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(245, 158, 11, 0.4)');
    gradient.addColorStop(1, 'rgba(245, 158, 11, 0)');

    new Chart(repayCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($month_labels); ?>,
            datasets: [{
                label: 'Collections (TZS)',
                data: <?php echo json_encode($month_totals); ?>,
                borderColor: '#f59e0b',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b'
            }]
        },
        options: chartOptions
    });
});
</script>

<?php 
} else { 
    // ENTREPRENEUR DASHBOARD
    // Fetch entrepreneur specific data
    $stmt = $pdo->prepare("SELECT * FROM entrepreneurs WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $ent = $stmt->fetch();
    
    if ($ent) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE entrepreneur_id = ? AND status = 'active'");
        $stmt->execute([$ent['id']]);
        $active_loans = $stmt->fetchColumn();

        $stmt = $pdo->prepare("SELECT SUM(amount_paid) FROM repayments r JOIN loans l ON r.loan_id = l.id WHERE l.entrepreneur_id = ?");
        $stmt->execute([$ent['id']]);
        $total_repaid = $stmt->fetchColumn() ?: 0;

        $stmt = $pdo->prepare("SELECT * FROM loans WHERE entrepreneur_id = ? ORDER BY application_date DESC LIMIT 5");
        $stmt->execute([$ent['id']]);
        $my_loans = $stmt->fetchAll();

        // Fetch recent notifications
        $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->execute([$_SESSION['user_id']]);
        $my_notifications = $stmt->fetchAll();

        // Calculate total debt
        $stmt = $pdo->prepare("SELECT SUM(amount + (amount * interest_rate / 100 * tenure_months)) as total_due FROM loans WHERE entrepreneur_id = ? AND status IN ('active', 'defaulted')");
        $stmt->execute([$ent['id']]);
        $total_due = $stmt->fetchColumn() ?: 0;
        $remaining_debt = max(0, $total_due - $total_repaid);
    }
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold"><?php echo __('welcome'); ?>, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
            <p class="text-muted">Huu ndio muhtasari wa biashara yako leo.</p>
        </div>
    </div>

    <?php if (!$ent): ?>
        <div class="alert alert-info shadow-sm border-0">
            <i class="fas fa-info-circle me-2"></i> Inaonekana bado hujajaza wasifu wa biashara yako. 
            <a href="modules/entrepreneurs/register.php" class="alert-link">Jisajili hapa</a> ili uweze kuomba mikopo na huduma nyingine.
        </div>
    <?php else: ?>
        <?php if ($remaining_debt > 0): ?>
            <div class="alert alert-warning shadow-sm border-0 mb-4 d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
                <div>
                    <h6 class="mb-1 fw-bold"><?php echo __('debt_reminder'); ?></h6>
                    <p class="mb-0 small">Una deni linaloendelea la <strong>TZS <?php echo number_format($remaining_debt); ?></strong>. Tafadhali hakikisha unalipa marejesho yako kwa wakati ili kuepuka usumbufu na hatua za kisheria.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card bg-gradient-loans">
                    <i class="fas fa-hand-holding-usd card-icon"></i>
                    <h5><?php echo __('active_loans'); ?></h5>
                    <h3><?php echo $active_loans; ?></h3>
                    <p>Mikopo inayohitaji marejesho</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-gradient-collections">
                    <i class="fas fa-wallet card-icon"></i>
                    <h5><?php echo __('total_repayments'); ?></h5>
                    <h3><?php echo number_format($total_repaid); ?> <small class="fs-6"><?php echo CURRENCY; ?></small></h3>
                    <p>Marejesho uliyofanya mpaka sasa</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card bg-gradient-smes">
                    <i class="fas fa-industry card-icon"></i>
                    <h5><?php echo __('business_status'); ?></h5>
                    <h3><?php echo ucfirst($ent['verification_status']); ?></h3>
                    <p>Hali ya uhakiki wa SIDO</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-8">
                <!-- Recent Loans -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-history me-2 text-primary"></i> <?php echo __('recent_loans'); ?>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th><?php echo __('amount'); ?></th>
                                    <th><?php echo __('tenure'); ?></th>
                                    <th><?php echo __('status'); ?></th>
                                    <th><?php echo __('date'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($my_loans as $l): ?>
                                <tr>
                                    <td><strong><?php echo number_format($l['amount']); ?></strong></td>
                                    <td><?php echo $l['tenure_months']; ?> Mos</td>
                                    <td><span class="badge bg-<?php echo ($l['status'] == 'active' ? 'success' : 'warning'); ?>"><?php echo ucfirst($l['status']); ?></span></td>
                                    <td><?php echo $l['application_date']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($my_loans)): ?>
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Hujaomba mkopo wowote bado.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white fw-bold">
                        <i class="fas fa-bell me-2 text-warning"></i> <?php echo __('notifications'); ?>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($my_notifications as $notif): ?>
                                <div class="list-group-item py-3">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <h6 class="mb-1 fw-bold"><?php echo ucfirst($notif['type']); ?></h6>
                                        <small class="text-muted"><?php echo date('M d, H:i', strtotime($notif['created_at'])); ?></small>
                                    </div>
                                    <p class="mb-1 small text-muted"><?php echo htmlspecialchars($notif['message']); ?></p>
                                </div>
                            <?php endforeach; ?>
                            <?php if (empty($my_notifications)): ?>
                                <div class="p-4 text-center text-muted small">Huna taarifa yoyote mpya.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold"><?php echo __('quick_services'); ?></div>
                    <div class="card-body">
                        <div class="d-grid gap-3">
                            <a href="modules/loans/apply.php" class="btn btn-primary py-3">
                                <i class="fas fa-plus-circle me-2"></i> <?php echo __('apply_loan'); ?>
                            </a>
                            <a href="modules/market/add_product.php" class="btn btn-success py-3">
                                <i class="fas fa-store me-2"></i> <?php echo __('add_product'); ?>
                            </a>
                            <a href="modules/trainings/index.php" class="btn btn-outline-dark py-3">
                                <i class="fas fa-graduation-cap me-2"></i> <?php echo __('join_training'); ?>
                            </a>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded border">
                            <h6 class="fw-bold mb-2 small"><i class="fas fa-gavel me-2"></i> <?php echo __('system_rules'); ?></h6>
                            <p class="mb-0 x-small text-muted">Mteja anapaswa kurejesha mkopo kabla ya tarehe ya mwisho. Kushindwa kufanya hivyo kunaweza kupelekea kufuatwa kwa sheria za nchi.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php 
} 
require_once 'includes/footer.php'; 
?>

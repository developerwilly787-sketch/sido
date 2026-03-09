<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
requireAdmin();

require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Fetch audit logs with user details
$stmt = $pdo->query("SELECT a.*, u.full_name, u.role 
                    FROM audit_logs a 
                    LEFT JOIN users u ON a.user_id = u.id 
                    ORDER BY a.created_at DESC 
                    LIMIT 100");
$logs = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-clipboard-list me-2 text-primary"></i> System Audit Logs</h2>
        <p class="text-muted">Daftari la matukio yote yanayofanyika kwenye mfumo (Nani, Nini, Lini).</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Recent Activities (Last 100)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Details</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="small fw-medium"><?php echo date('M d, H:i:s', strtotime($log['created_at'])); ?></td>
                                <td>
                                    <div class="fw-bold small"><?php echo htmlspecialchars($log['full_name'] ?? 'System/Deleted'); ?></div>
                                    <div class="text-muted x-small"><?php echo ucfirst($log['role'] ?? '-'); ?></div>
                                </td>
                                <td>
                                    <span class="badge <?php 
                                        echo strpos($log['action'], 'Delete') !== false ? 'bg-danger-subtle text-danger' : 
                                            (strpos($log['action'], 'Login') !== false ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary'); 
                                    ?> border">
                                        <?php echo htmlspecialchars($log['action']); ?>
                                    </span>
                                </td>
                                <td class="small"><?php echo htmlspecialchars($log['module']); ?></td>
                                <td class="small text-muted"><?php echo htmlspecialchars($log['details'] ?? '-'); ?></td>
                                <td class="x-small text-muted font-monospace"><?php echo htmlspecialchars($log['ip_address']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($logs)): ?>
                            <tr><td colspan="6" class="text-center py-5 text-muted">Hakuna kumbukumbu za matukio bado.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

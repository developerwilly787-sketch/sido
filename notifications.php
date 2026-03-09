<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

// Fetch all notifications for the user
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

// Mark all as read
$pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")->execute([$_SESSION['user_id']]);
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold"><i class="fas fa-bell me-2 text-warning"></i> Taarifa Zangu</h2>
        <p class="text-muted">Historia ya ujumbe na taarifa zote ulizotumiwa na mfumo.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                <?php foreach ($notifications as $notif): ?>
                    <div class="list-group-item py-4 <?php echo !$notif['is_read'] ? 'bg-light' : ''; ?>">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 fw-bold">
                                <?php if ($notif['type'] == 'payment'): ?>
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                <?php elseif ($notif['type'] == 'reminder'): ?>
                                    <i class="fas fa-clock text-warning me-2"></i>
                                <?php else: ?>
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                <?php endif; ?>
                                <?php echo ucfirst($notif['type']); ?>
                            </h5>
                            <small class="text-muted fw-medium"><?php echo date('M d, Y - H:i', strtotime($notif['created_at'])); ?></small>
                        </div>
                        <p class="mb-0 text-secondary" style="font-size: 1rem; line-height: 1.6;">
                            <?php echo htmlspecialchars($notif['message']); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
                
                <?php if (empty($notifications)): ?>
                    <div class="p-5 text-center">
                        <i class="fas fa-bell-slash fa-3x text-light mb-3"></i>
                        <p class="text-muted">Huna taarifa yoyote kwa sasa.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch all trainings
$stmt = $pdo->query("SELECT * FROM trainings ORDER BY start_date DESC");
$trainings = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Training / Workshops</h2>
        <?php if (isStaff()): ?>
            <a href="create.php" class="btn btn-success"><i class="fas fa-plus me-2"></i> Create Workshop</a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php foreach ($trainings as $t): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-light d-flex justify-content-between">
                        <span class="badge bg-<?php echo ($t['status'] == 'upcoming' ? 'info' : ($t['status'] == 'completed' ? 'secondary' : 'success')); ?>">
                            <?php echo ucfirst($t['status']); ?>
                        </span>
                        <small class="text-muted"><i class="fas fa-calendar-alt me-1"></i> <?php echo $t['start_date']; ?></small>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($t['title']); ?></h5>
                        <p class="card-text text-muted small"><?php echo htmlspecialchars(substr($t['description'], 0, 100)) . '...'; ?></p>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-map-marker-alt me-2 text-danger"></i> <?php echo htmlspecialchars($t['location']); ?></li>
                            <li><i class="fas fa-user-tie me-2 text-primary"></i> Trainer: <?php echo htmlspecialchars($t['trainer']); ?></li>
                            <li><i class="fas fa-users me-2 text-success"></i> Capacity: <?php echo $t['capacity']; ?></li>
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-grid">
                        <?php if (isStaff()): ?>
                            <a href="attendance.php?id=<?php echo $t['id']; ?>" class="btn btn-outline-primary btn-sm">Manage Attendance</a>
                        <?php else: ?>
                            <a href="register.php?id=<?php echo $t['id']; ?>" class="btn btn-success btn-sm">Register Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($trainings)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-chalkboard fa-3x text-muted mb-3"></i>
                <p class="text-muted">No workshops found. Check back later!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

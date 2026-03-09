<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch incubation programs
$stmt = $pdo->query("SELECT i.*, e.business_name, u.full_name as owner_name FROM incubation i JOIN entrepreneurs e ON i.entrepreneur_id = e.id JOIN users u ON e.user_id = u.id ORDER BY i.start_date DESC");
$incubations = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Incubation / Business Development</h2>
        <?php if (isStaff()): ?>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addIncubationModal">
                <i class="fas fa-plus me-2"></i> Enroll Startup
            </button>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php foreach ($incubations as $i): ?>
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="mb-1"><?php echo htmlspecialchars($i['business_name']); ?></h4>
                                <p class="text-muted small mb-0"><i class="fas fa-user me-2"></i> Owner: <?php echo htmlspecialchars($i['owner_name']); ?></p>
                            </div>
                            <span class="badge bg-<?php echo ($i['status'] == 'active' ? 'primary' : 'success'); ?>">
                                <?php echo ucfirst($i['status']); ?>
                            </span>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted d-block">Mentor</small>
                                <strong><?php echo htmlspecialchars($i['mentor_name']); ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-muted d-block">Program End</small>
                                <strong><?php echo $i['expected_end_date']; ?></strong>
                            </div>
                        </div>

                        <h6>Milestones & Progress</h6>
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 45%;" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        
                        <div class="list-group list-group-flush small">
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle text-success me-2"></i> Business Plan Finalization</span>
                                <span class="badge bg-light text-dark">Completed</span>
                            </div>
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-circle text-warning me-2"></i> Product Certification (TBS/TFDA)</span>
                                <span class="badge bg-light text-dark">In Progress</span>
                            </div>
                            <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                <span><i class="far fa-circle text-muted me-2"></i> Market Entry Strategy</span>
                                <span class="badge bg-light text-dark">Pending</span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top-0 text-center">
                        <a href="details.php?id=<?php echo $i['id']; ?>" class="btn btn-sm btn-outline-primary">View Full Roadmap</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($incubations)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-rocket fa-3x text-muted mb-3"></i>
                <p class="text-muted">No startups in the incubation program yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

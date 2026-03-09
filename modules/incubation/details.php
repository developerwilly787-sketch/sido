<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$incubation_id = $_GET['id'] ?? '';
if (!$incubation_id) redirect('index.php');

// Fetch incubation program details
$stmt = $pdo->prepare("SELECT i.*, e.business_name, u.full_name as owner_name FROM incubation i JOIN entrepreneurs e ON i.entrepreneur_id = e.id JOIN users u ON e.user_id = u.id WHERE i.id = ?");
$stmt->execute([$incubation_id]);
$incubation = $stmt->fetch();

if (!$incubation) redirect('index.php');

// Milestone logic (in prototype, we'll use some hardcoded milestones for demonstration)
$milestones = [
    ['title' => 'Business Plan Finalization', 'status' => 'completed', 'date' => '2024-02-15'],
    ['title' => 'Product Certification (TBS/TFDA)', 'status' => 'in_progress', 'date' => '2024-03-30'],
    ['title' => 'Market Entry Strategy', 'status' => 'pending', 'date' => '2024-05-10'],
    ['title' => 'Financial Management Training', 'status' => 'pending', 'date' => '2024-06-20'],
    ['title' => 'Product Packaging & Branding', 'status' => 'pending', 'date' => '2024-08-05'],
];
?>

<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2>Incubation Roadmap: <?php echo htmlspecialchars($incubation['business_name']); ?></h2>
            <p class="text-muted mb-0"><i class="fas fa-user-tie me-2"></i> Mentor: <strong><?php echo htmlspecialchars($incubation['mentor_name']); ?></strong></p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Programs</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">Program Summary</div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Entrepreneur</small>
                        <strong><?php echo htmlspecialchars($incubation['owner_name']); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Start Date</small>
                        <strong><?php echo $incubation['start_date']; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Target Graduation</small>
                        <strong><?php echo $incubation['expected_end_date']; ?></strong>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted d-block">Overall Progress</small>
                        <div class="progress" style="height: 12px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">Development Milestones</div>
                <div class="card-body">
                    <div class="timeline">
                        <?php foreach ($milestones as $m): ?>
                            <div class="timeline-item d-flex mb-4">
                                <div class="timeline-icon me-3">
                                    <?php if ($m['status'] == 'completed'): ?>
                                        <i class="fas fa-check-circle text-success fs-4"></i>
                                    <?php elseif ($m['status'] == 'in_progress'): ?>
                                        <i class="fas fa-clock text-warning fs-4"></i>
                                    <?php else: ?>
                                        <i class="far fa-circle text-muted fs-4"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="mb-1 fw-bold"><?php echo $m['title']; ?></h6>
                                    <p class="small text-muted mb-1">Target Date: <?php echo $m['date']; ?></p>
                                    <span class="badge bg-<?php echo ($m['status'] == 'completed' ? 'success' : ($m['status'] == 'in_progress' ? 'warning text-dark' : 'light text-dark')); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $m['status'])); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .timeline { position: relative; padding-left: 10px; }
    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    .timeline-item { position: relative; z-index: 1; }
    .timeline-icon { background: white; border-radius: 50%; padding: 2px; }
</style>

<?php require_once '../../includes/footer.php'; ?>

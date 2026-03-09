<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$training_id = $_GET['id'] ?? '';
if (!$training_id) redirect('index.php');

// Fetch training details
$stmt = $pdo->prepare("SELECT * FROM trainings WHERE id = ?");
$stmt->execute([$training_id]);
$training = $stmt->fetch();

if (!$training) redirect('index.php');

// Fetch participants
$stmt = $pdo->prepare("SELECT tp.*, e.business_name, u.full_name 
                        FROM training_participants tp 
                        JOIN entrepreneurs e ON tp.entrepreneur_id = e.id 
                        JOIN users u ON e.user_id = u.id 
                        WHERE tp.training_id = ?");
$stmt->execute([$training_id]);
$participants = $stmt->fetchAll();

// Update status
if (isset($_GET['p_id']) && isset($_GET['status'])) {
    $p_id = $_GET['p_id'];
    $status = $_GET['status'];
    $stmt = $pdo->prepare("UPDATE training_participants SET attendance_status = ? WHERE id = ?");
    $stmt->execute([$status, $p_id]);
    redirect("attendance.php?id=$training_id&msg=Status updated");
}

// Issue certificate
if (isset($_GET['issue_cert'])) {
    $p_id = $_GET['issue_cert'];
    $stmt = $pdo->prepare("UPDATE training_participants SET certificate_issued = 1 WHERE id = ?");
    $stmt->execute([$p_id]);
    redirect("attendance.php?id=$training_id&msg=Certificate issued");
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Manage Attendance: <?php echo htmlspecialchars($training['title']); ?></h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to List</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo $_GET['msg']; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Registered Participants</span>
            <span class="badge bg-primary"><?php echo count($participants); ?> Registered</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Participant Name</th>
                            <th>Business Name</th>
                            <th>Status</th>
                            <th>Certificate</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($p['business_name']); ?></td>
                                <td>
                                    <?php 
                                        $badge = ($p['attendance_status'] == 'attended') ? 'bg-success' : (($p['attendance_status'] == 'absent') ? 'bg-danger' : 'bg-warning');
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($p['attendance_status']); ?></span>
                                </td>
                                <td>
                                    <?php if ($p['certificate_issued']): ?>
                                        <span class="badge bg-info">Issued</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Not Issued</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="attendance.php?id=<?php echo $training_id; ?>&p_id=<?php echo $p['id']; ?>&status=attended" class="btn btn-sm btn-success" title="Mark Attended"><i class="fas fa-check"></i></a>
                                        <a href="attendance.php?id=<?php echo $training_id; ?>&p_id=<?php echo $p['id']; ?>&status=absent" class="btn btn-sm btn-danger" title="Mark Absent"><i class="fas fa-times"></i></a>
                                        <?php if ($p['attendance_status'] == 'attended' && !$p['certificate_issued']): ?>
                                            <a href="attendance.php?id=<?php echo $training_id; ?>&issue_cert=<?php echo $p['id']; ?>" class="btn btn-sm btn-info text-white" title="Issue Certificate"><i class="fas fa-certificate"></i></a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($participants)): ?>
                            <tr><td colspan="5" class="text-center py-4">No participants registered yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

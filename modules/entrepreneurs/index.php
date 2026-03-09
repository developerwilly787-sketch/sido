<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch all entrepreneurs
$stmt = $pdo->query("SELECT e.*, u.full_name, u.email FROM entrepreneurs e JOIN users u ON e.user_id = u.id ORDER BY e.created_at DESC");
$entrepreneurs = $stmt->fetchAll();

// Handle status updates
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = ($action === 'approve') ? 'approved' : 'rejected';
    
    $stmt = $pdo->prepare("UPDATE entrepreneurs SET verification_status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    redirect('index.php?msg=Status updated successfully');
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>SMEs & Entrepreneurs</h2>
        <a href="register.php" class="btn btn-success"><i class="fas fa-plus me-2"></i> Register New SME</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo $_GET['msg']; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Business Name</th>
                            <th>Owner</th>
                            <th>Type</th>
                            <th>NIDA</th>
                            <th>Verification</th>
                            <th>Date Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entrepreneurs as $e): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($e['business_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($e['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($e['business_type']); ?></td>
                                <td><?php echo htmlspecialchars($e['nida_number']); ?></td>
                                <td>
                                    <?php if ($e['verification_status'] == 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php elseif ($e['verification_status'] == 'rejected'): ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('Y-m-d', strtotime($e['created_at'])); ?></td>
                                <td>
                                    <?php if ($e['verification_status'] == 'pending'): ?>
                                        <a href="index.php?id=<?php echo $e['id']; ?>&action=approve" class="btn btn-sm btn-success" onclick="return confirm('Approve this SME?')"><i class="fas fa-check"></i></a>
                                        <a href="index.php?id=<?php echo $e['id']; ?>&action=reject" class="btn btn-sm btn-danger" onclick="return confirm('Reject this SME?')"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                    <a href="view.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-info"><i class="fas fa-eye text-white"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

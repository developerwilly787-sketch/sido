<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch all loans
$stmt = $pdo->query("SELECT l.*, e.business_name, u.full_name FROM loans l JOIN entrepreneurs e ON l.entrepreneur_id = e.id JOIN users u ON e.user_id = u.id ORDER BY l.created_at DESC");
$loans = $stmt->fetchAll();

// Handle status updates
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = $action; // e.g., 'approved', 'rejected', 'active', 'closed'
    
    $update_fields = "status = ?";
    $params = [$status, $id];
    
    if ($status === 'approved') {
        $update_fields .= ", approval_date = CURRENT_DATE";
    } elseif ($status === 'active') {
        $update_fields .= ", disbursement_date = CURRENT_DATE";
    }

    $stmt = $pdo->prepare("UPDATE loans SET $update_fields WHERE id = ?");
    $stmt->execute($params);
    redirect('index.php?msg=Loan status updated to ' . $status);
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Loan Management</h2>
        <a href="apply.php" class="btn btn-success"><i class="fas fa-plus me-2"></i> New Loan Application</a>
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
                            <th>ID</th>
                            <th>Business Name</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Tenure</th>
                            <th>Applied On</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $l): ?>
                            <tr>
                                <td>#<?php echo $l['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($l['business_name']); ?></strong></td>
                                <td><?php echo number_format($l['amount'], 2); ?> <?php echo CURRENCY; ?></td>
                                <td>
                                    <?php 
                                        $badge = 'bg-secondary';
                                        if ($l['status'] == 'approved') $badge = 'bg-info';
                                        if ($l['status'] == 'active') $badge = 'bg-success';
                                        if ($l['status'] == 'rejected') $badge = 'bg-danger';
                                        if ($l['status'] == 'defaulted') $badge = 'bg-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($l['status']); ?></span>
                                </td>
                                <td><?php echo $l['tenure_months']; ?> Months</td>
                                <td><?php echo $l['application_date']; ?></td>
                                <td>
                                    <div class="btn-group">
                                        <?php if ($l['status'] == 'pending'): ?>
                                            <a href="index.php?id=<?php echo $l['id']; ?>&action=approved" class="btn btn-sm btn-info" title="Approve"><i class="fas fa-check"></i></a>
                                            <a href="index.php?id=<?php echo $l['id']; ?>&action=rejected" class="btn btn-sm btn-danger" title="Reject"><i class="fas fa-times"></i></a>
                                        <?php elseif ($l['status'] == 'approved'): ?>
                                            <a href="index.php?id=<?php echo $l['id']; ?>&action=active" class="btn btn-sm btn-success" title="Disburse"><i class="fas fa-hand-holding-usd"></i></a>
                                        <?php elseif ($l['status'] == 'active'): ?>
                                            <a href="repayment.php?loan_id=<?php echo $l['id']; ?>" class="btn btn-sm btn-primary" title="Record Repayment"><i class="fas fa-money-bill-wave"></i></a>
                                        <?php endif; ?>
                                        <a href="view.php?id=<?php echo $l['id']; ?>" class="btn btn-sm btn-outline-secondary" title="View Details"><i class="fas fa-eye"></i></a>
                                    </div>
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

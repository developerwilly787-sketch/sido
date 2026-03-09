<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$id = $_GET['id'] ?? '';
if (!$id) redirect('index.php');

// Fetch entrepreneur details
$stmt = $pdo->prepare("SELECT e.*, u.full_name, u.email FROM entrepreneurs e JOIN users u ON e.user_id = u.id WHERE e.id = ?");
$stmt->execute([$id]);
$e = $stmt->fetch();

if (!$e) redirect('index.php');

// Fetch documents if any
$docs = json_decode($e['documents_json'], true) ?: [];

// Fetch recent loans for this entrepreneur
$stmt = $pdo->prepare("SELECT * FROM loans WHERE entrepreneur_id = ? ORDER BY created_at DESC");
$stmt->execute([$id]);
$loans = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2>SME Details: <?php echo htmlspecialchars($e['business_name']); ?></h2>
            <p class="text-muted mb-0">Owner: <strong><?php echo htmlspecialchars($e['full_name']); ?></strong></p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to List</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light fw-bold">Business Information</div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Business Type</small>
                        <strong><?php echo htmlspecialchars($e['business_type']); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">NIDA Number</small>
                        <strong><?php echo htmlspecialchars($e['nida_number']); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Phone Number</small>
                        <strong><?php echo htmlspecialchars($e['phone']); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Email</small>
                        <strong><?php echo htmlspecialchars($e['email']); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Address</small>
                        <strong><?php echo nl2br(htmlspecialchars($e['address'])); ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Verification Status</small>
                        <?php if ($e['verification_status'] == 'approved'): ?>
                            <span class="badge bg-success">Approved</span>
                        <?php elseif ($e['verification_status'] == 'rejected'): ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold">Uploaded Documents</div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if (empty($docs)): ?>
                            <div class="col-12 text-center py-3 text-muted">No documents uploaded.</div>
                        <?php else: ?>
                            <?php foreach ($docs as $key => $filename): ?>
                                <div class="col-md-4">
                                    <div class="p-3 border rounded text-center bg-light">
                                        <i class="fas fa-file-pdf fa-2x text-danger mb-2"></i>
                                        <p class="small mb-2 text-uppercase fw-bold"><?php echo str_replace('_', ' ', $key); ?></p>
                                        <a href="<?php echo BASE_URL; ?>uploads/<?php echo $filename; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View Document</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Loan History</div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Loan ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): ?>
                                <tr>
                                    <td>#<?php echo $loan['id']; ?></td>
                                    <td><?php echo number_format($loan['amount']); ?> <?php echo CURRENCY; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo ($loan['status'] == 'active' ? 'success' : ($loan['status'] == 'pending' ? 'warning text-dark' : 'secondary')); ?>">
                                            <?php echo ucfirst($loan['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $loan['application_date']; ?></td>
                                    <td><a href="<?php echo BASE_URL; ?>modules/loans/view.php?id=<?php echo $loan['id']; ?>" class="btn btn-sm btn-link">View Details</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($loans)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No loans associated with this SME.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

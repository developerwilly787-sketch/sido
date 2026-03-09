<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$id = $_GET['id'] ?? '';
if (!$id) redirect('index.php');

// Fetch loan details
$stmt = $pdo->prepare("SELECT l.*, e.business_name, u.full_name as owner_name FROM loans l JOIN entrepreneurs e ON l.entrepreneur_id = e.id JOIN users u ON e.user_id = u.id WHERE l.id = ?");
$stmt->execute([$id]);
$loan = $stmt->fetch();

if (!$loan) redirect('index.php');

// Fetch repayment history
$stmt = $pdo->prepare("SELECT * FROM repayments WHERE loan_id = ? ORDER BY payment_date DESC");
$stmt->execute([$id]);
$repayments = $stmt->fetchAll();

$total_paid = array_sum(array_column($repayments, 'amount_paid'));
$total_due = $loan['amount'] + ($loan['amount'] * $loan['interest_rate'] / 100 * $loan['tenure_months']);
$balance = max(0, $total_due - $total_paid);
?>

<div class="container-fluid">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h2>Loan Details: #<?php echo $id; ?></h2>
            <p class="text-muted mb-0">SME: <strong><?php echo htmlspecialchars($loan['business_name']); ?></strong> (Owner: <?php echo htmlspecialchars($loan['owner_name']); ?>)</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Loans</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-light fw-bold">Loan Terms & Status</div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Principal Amount</small>
                        <strong><?php echo number_format($loan['amount']); ?> <?php echo CURRENCY; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Interest Rate</small>
                        <strong><?php echo $loan['interest_rate']; ?>% Monthly</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Tenure</small>
                        <strong><?php echo $loan['tenure_months']; ?> Months</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Application Date</small>
                        <strong><?php echo $loan['application_date']; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Current Status</small>
                        <span class="badge bg-<?php echo ($loan['status'] == 'active' ? 'success' : ($loan['status'] == 'pending' ? 'warning text-dark' : 'secondary')); ?>">
                            <?php echo ucfirst($loan['status']); ?>
                        </span>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <small class="text-muted d-block">Total to Repay (Principal + Interest)</small>
                        <strong><?php echo number_format($total_due); ?> <?php echo CURRENCY; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block text-success">Total Paid</small>
                        <strong class="text-success"><?php echo number_format($total_paid); ?> <?php echo CURRENCY; ?></strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block text-danger">Outstanding Balance</small>
                        <strong class="text-danger"><?php echo number_format($balance); ?> <?php echo CURRENCY; ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-light fw-bold">Repayment History</div>
                <div class="card-body p-0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount Paid</th>
                                <th>Method</th>
                                <th>Receipt</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repayments as $r): ?>
                                <tr>
                                    <td><?php echo $r['payment_date']; ?></td>
                                    <td><?php echo number_format($r['amount_paid']); ?> <?php echo CURRENCY; ?></td>
                                    <td><?php echo $r['payment_method']; ?></td>
                                    <td><code><?php echo $r['receipt_number']; ?></code></td>
                                    <td><a href="invoice.php?repayment_id=<?php echo $r['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0">Invoice</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($repayments)): ?>
                                <tr><td colspan="5" class="text-center py-4 text-muted">No repayments recorded for this loan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold">Purpose & Notes</div>
                <div class="card-body">
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($loan['purpose'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

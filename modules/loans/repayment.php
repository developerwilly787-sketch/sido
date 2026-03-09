<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$loan_id = $_GET['loan_id'] ?? '';
if (!$loan_id) redirect('index.php');

// Fetch loan details
$stmt = $pdo->prepare("SELECT l.*, e.business_name, e.phone, e.user_id 
                        FROM loans l 
                        JOIN entrepreneurs e ON l.entrepreneur_id = e.id 
                        WHERE l.id = ?");
$stmt->execute([$loan_id]);
$loan = $stmt->fetch();

if (!$loan) redirect('index.php');

// Fetch existing repayments
$stmt = $pdo->prepare("SELECT * FROM repayments WHERE loan_id = ? ORDER BY payment_date DESC");
$stmt->execute([$loan_id]);
$repayments = $stmt->fetchAll();

$total_paid = array_sum(array_column($repayments, 'amount_paid'));
$balance = ($loan['amount'] + ($loan['amount'] * $loan['interest_rate'] / 100 * $loan['tenure_months'])) - $total_paid;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount_paid = $_POST['amount_paid'] ?? '';
    $payment_date = $_POST['payment_date'] ?? date('Y-m-d');
    $payment_method = $_POST['payment_method'] ?? '';
    $receipt_number = !empty($_POST['receipt_number']) ? $_POST['receipt_number'] : uniqid('SIDO-');

    if (empty($amount_paid) || empty($payment_method)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO repayments (loan_id, amount_paid, payment_date, payment_method, receipt_number) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$loan_id, $amount_paid, $payment_date, $payment_method, $receipt_number]);
            
            // Check if loan is fully paid
            if ($balance - $amount_paid <= 0) {
                $stmt = $pdo->prepare("UPDATE loans SET status = 'closed' WHERE id = ?");
                $stmt->execute([$loan_id]);
            }

            $success = "Repayment recorded successfully!";
            
            // Send Notification
            $msg = "Habari " . $loan['business_name'] . ", tumepokea marejesho yako ya TZS " . number_format($amount_paid) . " kwa Mkopo #" . $loan_id . ". Salio lako jipya ni TZS " . number_format(max(0, $balance - $amount_paid)) . ". Asante!";
            sendNotification($loan['user_id'], $loan['phone'], $msg, 'payment');

            // Refresh repayments
            $stmt = $pdo->prepare("SELECT * FROM repayments WHERE loan_id = ? ORDER BY payment_date DESC");
            $stmt->execute([$loan_id]);
            $repayments = $stmt->fetchAll();
            $total_paid += $amount_paid;
            $balance -= $amount_paid;
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Record Repayment - Loan #<?php echo $loan_id; ?></h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Loans</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4 border-primary">
                <div class="card-header bg-primary text-white">Loan Summary</div>
                <div class="card-body">
                    <p><strong>SME:</strong> <?php echo htmlspecialchars($loan['business_name']); ?></p>
                    <p><strong>Principal:</strong> <?php echo number_format($loan['amount'], 2); ?> <?php echo CURRENCY; ?></p>
                    <p><strong>Tenure:</strong> <?php echo $loan['tenure_months']; ?> Months</p>
                    <hr>
                    <p><strong>Total Paid:</strong> <?php echo number_format($total_paid, 2); ?> <?php echo CURRENCY; ?></p>
                    <p class="h5"><strong>Balance:</strong> <span class="text-danger"><?php echo number_format(max(0, $balance), 2); ?> <?php echo CURRENCY; ?></span></p>
                </div>
            </div>

            <div class="card border-success">
                <div class="card-header bg-success text-white">Add Repayment</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Amount Paid (<?php echo CURRENCY; ?>)</label>
                            <input type="number" name="amount_paid" class="form-control" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Date</label>
                            <input type="date" name="payment_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="M-Pesa">M-Pesa</option>
                                <option value="Tigo-Pesa">Tigo-Pesa</option>
                                <option value="Airtel-Money">Airtel-Money</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Receipt Number</label>
                            <input type="text" name="receipt_number" class="form-control" placeholder="Optional - Auto-generated if blank">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Save Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-light">Repayment History</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Receipt</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($repayments as $r): ?>
                                <tr>
                                    <td><?php echo $r['payment_date']; ?></td>
                                    <td><?php echo number_format($r['amount_paid'], 2); ?></td>
                                    <td><?php echo $r['payment_method']; ?></td>
                                    <td><code><?php echo $r['receipt_number']; ?></code></td>
                                    <td>
                                        <a href="invoice.php?repayment_id=<?php echo $r['id']; ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-print me-1"></i> Invoice</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($repayments)): ?>
                                <tr><td colspan="5" class="text-center py-3">No payments recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

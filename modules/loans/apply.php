<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch approved SMEs
$stmt = $pdo->query("SELECT id, business_name FROM entrepreneurs WHERE verification_status = 'approved'");
$smes = $stmt->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entrepreneur_id = $_POST['entrepreneur_id'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $tenure_months = $_POST['tenure_months'] ?? '';
    $purpose = $_POST['purpose'] ?? '';
    $interest_rate = 5.00; // Default 5% monthly

    if (empty($entrepreneur_id) || empty($amount) || empty($tenure_months)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO loans (entrepreneur_id, amount, interest_rate, tenure_months, purpose, application_date, status) VALUES (?, ?, ?, ?, ?, CURRENT_DATE, 'pending')");
            $stmt->execute([$entrepreneur_id, $amount, $interest_rate, $tenure_months, $purpose]);
            $success = "Loan application submitted successfully!";
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>New Loan Application</h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Loans</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Select SME / Entrepreneur</label>
                        <select name="entrepreneur_id" class="form-select" required>
                            <option value="">-- Choose Approved SME --</option>
                            <?php foreach ($smes as $sme): ?>
                                <option value="<?php echo $sme['id']; ?>"><?php echo htmlspecialchars($sme['business_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Loan Amount (<?php echo CURRENCY; ?>)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tenure (Months)</label>
                        <select name="tenure_months" class="form-select" required>
                            <option value="6">6 Months</option>
                            <option value="12">12 Months</option>
                            <option value="18">18 Months</option>
                            <option value="24">24 Months</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Purpose of Loan</label>
                        <textarea name="purpose" class="form-control" rows="2" placeholder="e.g., Expansion, Equipment, Raw materials"></textarea>
                    </div>
                </div>
                <div class="alert alert-info small">
                    <i class="fas fa-info-circle me-2"></i> Note: Standard SIDO interest rate of 5% monthly applies.
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

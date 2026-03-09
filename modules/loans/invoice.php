<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

$repayment_id = $_GET['repayment_id'] ?? '';
if (!$repayment_id) die("Repayment ID required.");

// Fetch repayment details
$stmt = $pdo->prepare("SELECT r.*, l.amount as loan_principal, e.business_name, e.address, e.phone, u.full_name as entrepreneur_name FROM repayments r JOIN loans l ON r.loan_id = l.id JOIN entrepreneurs e ON l.entrepreneur_id = e.id JOIN users u ON e.user_id = u.id WHERE r.id = ?");
$stmt->execute([$repayment_id]);
$repayment = $stmt->fetch();

if (!$repayment) die("Repayment record not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SIDO - Repayment Invoice #<?php echo $repayment['receipt_number']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .invoice-container { max-width: 800px; margin: 40px auto; background-color: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .invoice-header { border-bottom: 2px solid #2e7d32; padding-bottom: 20px; margin-bottom: 30px; }
        .sido-logo { color: #2e7d32; font-weight: bold; font-size: 24px; }
        .invoice-title { color: #555; text-transform: uppercase; letter-spacing: 2px; }
        .print-btn { margin-bottom: 20px; }
        @media print { .print-btn { display: none; } .invoice-container { box-shadow: none; margin: 0; padding: 0; } }
    </style>
</head>
<body>

<div class="container text-end mt-4">
    <button onclick="window.print()" class="btn btn-primary print-btn"><i class="fas fa-print me-2"></i> Print Invoice</button>
</div>

<div class="invoice-container">
    <div class="invoice-header d-flex justify-content-between align-items-center">
        <div>
            <div class="sido-logo">SIDO TANZANIA</div>
            <p class="text-muted small mb-0">Small Industries Development Organization</p>
            <p class="text-muted small mb-0">P.O. Box 2476, Dar es Salaam, Tanzania</p>
        </div>
        <div class="text-end">
            <h2 class="invoice-title mb-0">Invoice</h2>
            <p class="mb-0 text-muted">Receipt: <strong><?php echo $repayment['receipt_number']; ?></strong></p>
            <p class="mb-0 text-muted">Date: <?php echo date('d M, Y', strtotime($repayment['payment_date'])); ?></p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-success">Billed To:</h6>
            <h5 class="mb-1"><?php echo htmlspecialchars($repayment['business_name']); ?></h5>
            <p class="text-muted small mb-0"><?php echo htmlspecialchars($repayment['entrepreneur_name']); ?></p>
            <p class="text-muted small mb-0"><?php echo htmlspecialchars($repayment['address']); ?></p>
            <p class="text-muted small mb-0">Tel: <?php echo htmlspecialchars($repayment['phone']); ?></p>
        </div>
        <div class="col-6 text-end">
            <h6 class="text-success">Loan Reference:</h6>
            <p class="mb-0">Loan ID: #<?php echo $repayment['loan_id']; ?></p>
            <p class="mb-0">Principal: <?php echo number_format($repayment['loan_principal'], 2); ?> <?php echo CURRENCY; ?></p>
        </div>
    </div>

    <table class="table table-bordered mb-4">
        <thead class="table-light">
            <tr>
                <th>Description</th>
                <th class="text-center">Payment Method</th>
                <th class="text-end">Amount Paid</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Loan Installment Repayment</td>
                <td class="text-center"><?php echo $repayment['payment_method']; ?></td>
                <td class="text-end fw-bold"><?php echo number_format($repayment['amount_paid'], 2); ?> <?php echo CURRENCY; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="row justify-content-end">
        <div class="col-5">
            <table class="table table-borderless">
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-end"><?php echo number_format($repayment['amount_paid'], 2); ?></td>
                </tr>
                <tr class="border-top">
                    <td class="h5 fw-bold">TOTAL:</td>
                    <td class="h5 fw-bold text-end text-success"><?php echo number_format($repayment['amount_paid'], 2); ?> <?php echo CURRENCY; ?></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="mt-5 pt-4 border-top">
        <div class="row">
            <div class="col-6">
                <p class="small text-muted mb-1">Customer Signature:</p>
                <div style="height: 50px; border-bottom: 1px dotted #ccc; width: 200px;"></div>
            </div>
            <div class="col-6 text-end">
                <p class="small text-muted mb-1">Authorized Official:</p>
                <div style="height: 50px; border-bottom: 1px dotted #ccc; width: 200px; float: right;"></div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <p class="text-muted small">Thank you for your commitment to industrial development in Tanzania!</p>
    </div>
</div>

<!-- Font Awesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

</body>
</html>

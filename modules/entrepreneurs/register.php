<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireStaff();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = password_hash($_POST['password'] ?? 'sido123', PASSWORD_DEFAULT);
    $business_name = $_POST['business_name'] ?? '';
    $business_type = $_POST['business_type'] ?? '';
    $nida_number = $_POST['nida_number'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    try {
        $pdo->beginTransaction();
        
        // Handle File Uploads
        $docs = [];
        $upload_fields = ['nida_doc', 'license_doc', 'plan_doc'];
        foreach ($upload_fields as $field) {
            if (isset($_FILES[$field]) && $_FILES[$field]['error'] == 0) {
                $ext = pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION);
                $filename = $field . '_' . time() . '.' . $ext;
                $target = '../../uploads/' . $filename;
                if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
                    $docs[$field] = $filename;
                }
            }
        }
        $documents_json = json_encode($docs);

        // Create User
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'entrepreneur')");
        $stmt->execute([$username, $password, $email, $full_name]);
        $user_id = $pdo->lastInsertId();

        // Create Entrepreneur profile
        $stmt = $pdo->prepare("INSERT INTO entrepreneurs (user_id, business_name, business_type, nida_number, phone, address, documents_json) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $business_name, $business_type, $nida_number, $phone, $address, $documents_json]);
        
        $pdo->commit();
        $success = "SME Registered successfully with documents!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Register New SME</h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to List</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-4">
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3"><i class="fas fa-user-circle me-2 text-primary"></i> Entrepreneur Details</h5>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="e.g., Juma Rashidi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="juma@example.com" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-muted">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small text-muted">Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="255..." required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Business Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="P.O. Box..."></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold mb-3"><i class="fas fa-industry me-2 text-success"></i> Business Details</h5>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Business Name</label>
                            <input type="text" name="business_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Business Type</label>
                            <select name="business_type" class="form-select">
                                <option value="Food Processing">Food Processing</option>
                                <option value="Textiles & Garments">Textiles & Garments</option>
                                <option value="Leather & Footwear">Leather & Footwear</option>
                                <option value="Engineering & Metal Works">Engineering & Metal Works</option>
                                <option value="Woodworking & Furniture">Woodworking & Furniture</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">NIDA Number</label>
                            <input type="text" name="nida_number" class="form-control" placeholder="20-digit ID" required>
                        </div>
                        <h5 class="fw-bold mt-4 mb-3"><i class="fas fa-file-upload me-2 text-info"></i> Document Verification</h5>
                        <div class="mb-3">
                            <label class="form-label small text-muted">NIDA ID (Scan/Photo)</label>
                            <input type="file" name="nida_doc" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Business License (Scan/Photo)</label>
                            <input type="file" name="license_doc" class="form-control form-control-sm">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Business Plan (PDF/DOC)</label>
                            <input type="file" name="plan_doc" class="form-control form-control-sm">
                        </div>
                    </div>
                </div>
                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-success btn-lg shadow-sm">Register SME Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

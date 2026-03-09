<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

$error = '';
$success = '';

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['profile_pic'])) {
        $file = $_FILES['profile_pic'];
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_ext)) {
            if ($file['size'] < 5000000) { // 5MB limit
                $new_name = "profile_" . $_SESSION['user_id'] . "_" . time() . "." . $file_ext;
                $upload_path = UPLOAD_DIR . $new_name;

                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0777, true);
                }

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    // Delete old picture if exists
                    if ($user['profile_pic'] && file_exists(UPLOAD_DIR . $user['profile_pic'])) {
                        unlink(UPLOAD_DIR . $user['profile_pic']);
                    }

                    // Update database
                    $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                    $stmt->execute([$new_name, $_SESSION['user_id']]);
                    
                    // Update session
                    $_SESSION['profile_pic'] = $new_name;
                    logAction("Profile Picture Updated", "Profile");
                    
                    $success = "Picha yako imepandishwa kikamilifu!";
                } else {
                    $error = "Imeshindikana kuhifadhi picha. Jaribu tena.";
                }
            } else {
                $error = "Picha ni kubwa mno. Kiwango cha juu ni 5MB.";
            }
        } else {
            $error = "Aina hiki ya file hairuhusiwi. Tumia JPG, PNG au GIF.";
        }
    } elseif (isset($_POST['toggle_2fa'])) {
        $new_status = $user['two_factor_enabled'] ? 0 : 1;
        $stmt = $pdo->prepare("UPDATE users SET two_factor_enabled = ? WHERE id = ?");
        $stmt->execute([$new_status, $_SESSION['user_id']]);
        logAction("2FA " . ($new_status ? 'Enabled' : 'Disabled'), "Profile");
        $success = "Ulinzi wa 2FA umebadilishwa!";
    }

    // Refresh user data
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Wasifu Wangu (My Profile)</h2>
        <p class="text-muted">Simamia taarifa zako binafsi na picha ya utambulisho.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 text-center p-4">
                <div class="mb-3 position-relative d-inline-block mx-auto">
                    <?php if ($user['profile_pic']): ?>
                        <img src="<?php echo BASE_URL . 'uploads/' . $user['profile_pic']; ?>" class="rounded-circle border shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="bg-<?php echo isAdmin() ? 'primary' : (isLoanOfficer() ? 'success' : 'warning'); ?> text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 150px; height: 150px; font-size: 4rem;">
                            <i class="fas <?php echo isAdmin() ? 'fa-user-shield' : (isLoanOfficer() ? 'fa-user-tie' : 'fa-user-tag'); ?>"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h4>
                <p class="text-muted small mb-3"><?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?></p>
                
                <form method="POST" enctype="multipart/form-data" class="mt-2">
                    <label class="btn btn-outline-primary btn-sm mb-0 cursor-pointer">
                        <i class="fas fa-camera me-2"></i> Badilisha Picha
                        <input type="file" name="profile_pic" class="d-none" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold">Taarifa Binafsi</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small d-block">Jina Kamili</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['full_name']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block">Barua Pepe</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block">Username</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></span>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small d-block">Mamlaka (Role)</label>
                            <span class="badge bg-<?php echo isAdmin() ? 'primary' : (isLoanOfficer() ? 'success' : 'warning'); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                            </span>
                        </div>
                        <div class="col-12 mt-4 pt-3 border-top">
                            <h6 class="fw-bold mb-3"><i class="fas fa-shield-alt me-2 text-success"></i> Ulinzi wa Akaunti</h6>
                            <form method="POST">
                                <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded border">
                                    <div>
                                        <div class="fw-bold">Two-Factor Authentication (2FA)</div>
                                        <div class="text-muted small">Ongeza ulinzi kwa kuhitaji kodi ya siri kila unapoingia.</div>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="toggle_2fa" onchange="this.form.submit()" <?php echo $user['two_factor_enabled'] ? 'checked' : ''; ?> style="width: 3em; height: 1.5em;">
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-12 mt-3">
                            <a href="change_password.php" class="btn btn-light border btn-sm">
                                <i class="fas fa-key me-2 text-muted"></i> Badilisha Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

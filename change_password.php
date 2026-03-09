<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
requireLogin();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pass = $_POST['current_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    // Verify current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user && password_verify($current_pass, $user['password'])) {
        if ($new_pass === $confirm_pass) {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([password_hash($new_pass, PASSWORD_DEFAULT), $_SESSION['user_id']]);
            $success = "Password yako imebadilishwa kikamilifu!";
        } else {
            $error = "Password mpya na ya kurudia hazifanani.";
        }
    } else {
        $error = "Password ya sasa siyo sahihi.";
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Badilisha Password</h2>
        <p class="text-muted">Hakikisha unatumia password imara kulinda akaunti yako.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fas fa-check-circle me-2"></i> <?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="max-width: 500px;">
        <div class="card-body p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Password ya Sasa</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <hr>
                <div class="mb-3">
                    <label class="form-label">Password Mpya</label>
                    <input type="password" name="new_password" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label">Rudia Password Mpya</label>
                    <input type="password" name="confirm_password" class="form-control" required minlength="6">
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Hifadhi Password Mpya</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

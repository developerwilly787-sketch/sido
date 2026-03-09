<?php
require_once 'includes/db.php';
session_start();

if (!isset($_SESSION['2fa_user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['otp_code'] ?? '';
    $user_id = $_SESSION['2fa_user_id'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND two_factor_secret = ? AND two_factor_expiry > NOW()");
    $stmt->execute([$user_id, $code]);
    $user = $stmt->fetch();

    if ($user) {
        // Clear 2FA session and set main session
        unset($_SESSION['2fa_user_id']);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_pic'] = $user['profile_pic'];
        
        // Clear OTP
        $pdo->prepare("UPDATE users SET two_factor_secret = NULL, two_factor_expiry = NULL WHERE id = ?")
            ->execute([$user['id']]);

        // Log Login Action
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $pdo->prepare("INSERT INTO audit_logs (user_id, action, module, ip_address) VALUES (?, ?, ?, ?)")
            ->execute([$user['id'], 'User Login (2FA)', 'Auth', $ip]);

        header("Location: index.php");
        exit();
    } else {
        $error = "Kodi ya usalama siyo sahihi au imepitwa na wakati.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDO - 2FA Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .verify-card { width: 100%; max-width: 400px; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); background-color: white; }
        .btn-sido { background-color: #2e7d32; color: white; border: none; padding: 12px; font-weight: 600; }
        .btn-sido:hover { background-color: #1b5e20; color: white; }
    </style>
</head>
<body>
    <div class="verify-card text-center">
        <div class="mb-4">
            <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
            <h4 class="fw-bold">Uhakiki wa Usalama</h4>
            <p class="text-muted small">Tumeituma kodi ya siri kwenye mfumo wako wa taarifa. Tafadhali iingize hapa chini.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Kodi ya Siri (OTP)</label>
                <input type="text" name="otp_code" class="form-control form-control-lg text-center fw-bold" placeholder="000000" maxlength="6" autofocus required>
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-sido">HAKIKI KODI</button>
            </div>
            <a href="login.php" class="text-decoration-none small text-muted">Rudi kwenye Login</a>
        </form>
    </div>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>

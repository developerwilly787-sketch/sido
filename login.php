<?php
require_once 'includes/db.php';
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'active'");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Handle 2FA if enabled
        if ($user['two_factor_enabled']) {
            $otp = rand(100000, 999999);
            $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            
            $stmt = $pdo->prepare("UPDATE users SET two_factor_secret = ?, two_factor_expiry = ? WHERE id = ?");
            $stmt->execute([$otp, $expiry, $user['id']]);
            
            $_SESSION['2fa_user_id'] = $user['id'];
            // Simulation of sending SMS/Email
            $msg = "KODI YAKO YA USALAMA: $otp. Itatumika kwa dakika 10. Usitoe kwa mtu yeyote.";
            $pdo->prepare("INSERT INTO notifications (user_id, phone_number, message, type) VALUES (?, ?, ?, ?)")
                ->execute([$user['id'], 'USER_PHONE', $msg, 'alert']);
            
            header("Location: verify_2fa.php");
            exit();
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['profile_pic'] = $user['profile_pic'];
        
        // Log Login Action
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $pdo->prepare("INSERT INTO audit_logs (user_id, action, module, ip_address) VALUES (?, ?, ?, ?)")
            ->execute([$user['id'], 'User Login', 'Auth', $ip]);

        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDO - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background-color: white; }
        .btn-sido { background-color: #2e7d32; color: white; border: none; }
        .btn-sido:hover { background-color: #1b5e20; color: white; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="text-success fw-bold">SIDO TANZANIA</h3>
            <p class="text-muted">Management System Portal</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" required>
            </div>
            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-sido py-2">Sign In</button>
            </div>

            <div class="bg-light p-3 rounded border">
                <h6 class="fw-bold mb-2 small text-uppercase text-muted"><i class="fas fa-info-circle me-1"></i> Demo Credentials</h6>
                <div class="row g-2">
                    <div class="col-6">
                        <small class="d-block fw-bold text-dark">Administrator</small>
                        <code class="small text-primary">admin / sido123</code>
                    </div>
                    <div class="col-6 border-start ps-3">
                        <small class="d-block fw-bold text-dark">Loan Officer</small>
                        <code class="small text-primary">staff1 / sido123</code>
                    </div>
                    <div class="col-12 mt-2 border-top pt-2">
                        <small class="d-block fw-bold text-dark">Entrepreneur (John Doe)</small>
                        <code class="small text-primary">mjasiriamali1 / sido123</code>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>

<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
requireAdmin();

$id = $_GET['id'] ?? '';
$user = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $username = $_POST['username'] ?? '';
    $role = $_POST['role'] ?? 'entrepreneur';
    $status = $_POST['status'] ?? 'active';
    $password = $_POST['password'] ?? '';

    try {
        if ($id) {
            // Update
            $sql = "UPDATE users SET full_name = ?, email = ?, username = ?, role = ?, status = ? WHERE id = ?";
            $params = [$full_name, $email, $username, $role, $status, $id];
            
            if (!empty($password)) {
                $sql = "UPDATE users SET full_name = ?, email = ?, username = ?, role = ?, status = ?, password = ? WHERE id = ?";
                $params = [$full_name, $email, $username, $role, $status, password_hash($password, PASSWORD_DEFAULT), $id];
            }
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $success = "User updated successfully!";
        } else {
            // Create
            $hashed_pass = password_hash($password ?: 'sido123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, username, role, status, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $username, $role, $status, $hashed_pass]);
            $success = "User created successfully!";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2><?php echo $id ? 'Edit User' : 'Add New User'; ?></h2>
        <a href="users.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to List</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="max-width: 600px;">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $user ? htmlspecialchars($user['full_name']) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user ? htmlspecialchars($user['username']) : ''; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <?php echo $id ? '(Leave blank to keep current)' : ''; ?></label>
                    <input type="password" name="password" class="form-control" <?php echo $id ? '' : 'required'; ?>>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="entrepreneur" <?php echo ($user && $user['role'] == 'entrepreneur') ? 'selected' : ''; ?>>Entrepreneur</option>
                            <option value="loan_officer" <?php echo ($user && $user['role'] == 'loan_officer') ? 'selected' : ''; ?>>Loan Officer</option>
                            <option value="admin" <?php echo ($user && $user['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" <?php echo ($user && $user['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($user && $user['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success"><?php echo $id ? 'Update User' : 'Create User'; ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

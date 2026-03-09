<?php
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
requireAdmin();

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Handle status updates
if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'activate' || $action === 'deactivate') {
        $status = ($action === 'activate') ? 'active' : 'inactive';
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        logAction("User $status", "User Management", "User ID: $id");
        redirect('users.php?msg=User status updated');
    } elseif ($action === 'delete' && $id != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        logAction("User Deleted", "User Management", "User ID: $id");
        redirect('users.php?msg=User deleted successfully');
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User Management</h2>
        <a href="user_form.php" class="btn btn-success"><i class="fas fa-plus me-2"></i> Add System User</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo $_GET['msg']; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Date Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($u['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['username']); ?></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($u['role'] == 'admin' ? 'dark' : ($u['role'] == 'loan_officer' ? 'primary' : 'info')); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $u['role'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo ($u['status'] == 'active' ? 'success' : 'danger'); ?>-subtle text-<?php echo ($u['status'] == 'active' ? 'success' : 'danger'); ?> border border-<?php echo ($u['status'] == 'active' ? 'success' : 'danger'); ?>-subtle">
                                        <?php echo ucfirst($u['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($u['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                            <?php if ($u['status'] == 'active'): ?>
                                                <a href="users.php?id=<?php echo $u['id']; ?>&action=deactivate" class="btn btn-sm btn-outline-warning" title="Deactivate"><i class="fas fa-user-slash"></i></a>
                                            <?php else: ?>
                                                <a href="users.php?id=<?php echo $u['id']; ?>&action=activate" class="btn btn-sm btn-outline-success" title="Activate"><i class="fas fa-user-check"></i></a>
                                            <?php endif; ?>
                                            <a href="users.php?id=<?php echo $u['id']; ?>&action=delete" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')"><i class="fas fa-trash"></i></a>
                                        <?php endif; ?>
                                        <a href="user_form.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

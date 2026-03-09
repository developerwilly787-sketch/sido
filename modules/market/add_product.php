<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Check if entrepreneur profile exists for current user
$stmt = $pdo->prepare("SELECT id FROM entrepreneurs WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$entrepreneur = $stmt->fetch();

if (!$entrepreneur && !isAdmin()) {
    die("Only registered entrepreneurs can list products.");
}

$entrepreneur_id = $entrepreneur['id'] ?? null;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock_quantity = $_POST['stock_quantity'] ?? 0;
    $category = $_POST['category'] ?? '';

    if (empty($name) || empty($price)) {
        $error = "Product name and price are required.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (entrepreneur_id, name, description, price, stock_quantity, category) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$entrepreneur_id, $name, $description, $price, $stock_quantity, $category]);
            $success = "Product listed successfully!";
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>List New Product</h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Marketplace</a>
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
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g., SIDO Honey" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="Food & Beverages">Food & Beverages</option>
                            <option value="Handicrafts">Handicrafts</option>
                            <option value="Textiles">Textiles</option>
                            <option value="Leather Goods">Leather Goods</option>
                            <option value="Industrial Tools">Industrial Tools</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price (<?php echo CURRENCY; ?>)</label>
                        <input type="number" name="price" class="form-control" step="0.01" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Initial Stock Quantity</label>
                        <input type="number" name="stock_quantity" class="form-control" value="0">
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success btn-lg">List Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

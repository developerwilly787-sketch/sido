<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$product_id = $_GET['id'] ?? '';
if (!$product_id) redirect('index.php');

// Fetch product details
$stmt = $pdo->prepare("SELECT p.*, e.business_name FROM products p JOIN entrepreneurs e ON p.entrepreneur_id = e.id WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) redirect('index.php');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyer_name = $_POST['buyer_name'] ?? '';
    $buyer_phone = $_POST['buyer_phone'] ?? '';
    $quantity = $_POST['quantity'] ?? 1;
    $total_amount = $product['price'] * $quantity;

    if (empty($buyer_name) || empty($buyer_phone)) {
        $error = "Buyer name and phone are required.";
    } elseif ($quantity > $product['stock_quantity']) {
        $error = "Only " . $product['stock_quantity'] . " units available in stock.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Create Order
            $stmt = $pdo->prepare("INSERT INTO orders (product_id, buyer_name, buyer_phone, quantity, total_amount, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$product_id, $buyer_name, $buyer_phone, $quantity, $total_amount]);
            
            // Update Stock
            $stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
            $stmt->execute([$quantity, $product_id]);
            
            $pdo->commit();
            $success = "Order placed successfully! Total: " . number_format($total_amount, 2) . " " . CURRENCY;
            // Refresh product data
            $stmt = $pdo->prepare("SELECT p.*, e.business_name FROM products p JOIN entrepreneurs e ON p.entrepreneur_id = e.id WHERE p.id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="mb-4">
        <h2>Order: <?php echo htmlspecialchars($product['name']); ?></h2>
        <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i> Back to Marketplace</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <img src="<?php echo $product['image_path'] ?: 'https://via.placeholder.com/500x300?text=SIDO+Product'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="text-muted small">Seller: <strong><?php echo htmlspecialchars($product['business_name']); ?></strong></p>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    <h4 class="text-primary"><?php echo number_format($product['price'], 2); ?> <?php echo CURRENCY; ?></h4>
                    <p class="small text-muted"><i class="fas fa-boxes me-2"></i> Stock Available: <?php echo $product['stock_quantity']; ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">Buyer Information</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="buyer_name" class="form-control" placeholder="e.g., Juma Rashidi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="buyer_phone" class="form-control" placeholder="e.g., 0712XXXXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg" <?php echo $product['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>
                                <?php echo $product['stock_quantity'] <= 0 ? 'Out of Stock' : 'Place Order'; ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>

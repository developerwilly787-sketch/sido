<?php
require_once '../../includes/db.php';
require_once '../../includes/auth.php';
requireLogin();

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// Fetch products
$stmt = $pdo->query("SELECT p.*, e.business_name FROM products p JOIN entrepreneurs e ON p.entrepreneur_id = e.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Market Linkage - SME Products</h2>
        <?php if (isEntrepreneur() || isStaff()): ?>
            <a href="add_product.php" class="btn btn-success"><i class="fas fa-plus me-2"></i> List New Product</a>
        <?php endif; ?>
    </div>

    <div class="row">
        <?php foreach ($products as $p): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 product-card border-0 shadow-sm">
                    <img src="<?php echo $p['image_path'] ?: 'https://via.placeholder.com/300x200?text=SIDO+Product'; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($p['name']); ?>" style="height: 180px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="text-success small mb-1"><?php echo htmlspecialchars($p['category']); ?></h6>
                        <h5 class="card-title"><?php echo htmlspecialchars($p['name']); ?></h5>
                        <p class="text-muted small"><?php echo htmlspecialchars($p['business_name']); ?></p>
                        <h5 class="text-primary"><?php echo number_format($p['price'], 2); ?> <?php echo CURRENCY; ?></h5>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-grid">
                        <a href="order.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-success btn-sm">Place Order</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                <p class="text-muted">No products listed yet. Check back later!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .product-card { transition: transform 0.2s; }
    .product-card:hover { transform: translateY(-5px); }
</style>

<?php require_once '../../includes/footer.php'; ?>

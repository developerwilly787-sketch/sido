<?php
if (!isLoggedIn()) return;
// Get unread notifications count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$unread_count = $stmt->fetchColumn();
?>
<nav id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center">
            <div class="bg-success text-white rounded p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                <i class="fas fa-industry small"></i>
            </div>
            <h6 class="mb-0 text-white fw-bold">SIDO PORTAL</h6>
        </div>
        <button type="button" id="sidebarClose" class="btn btn-link text-white d-lg-none position-absolute top-0 end-0 mt-2">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>index.php"><i class="fas fa-th-large"></i> <?php echo __('dashboard'); ?></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>notifications.php" class="d-flex justify-content-between align-items-center">
                <span><i class="fas fa-bell"></i> <?php echo __('notifications'); ?></span>
                <?php if ($unread_count > 0): ?>
                    <span class="badge rounded-pill bg-danger"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
        </li>
        
        <?php if (isStaff()): ?>
            <li class="small text-uppercase px-4 mt-4 mb-2 opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Management</li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'entrepreneurs') !== false ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>modules/entrepreneurs/index.php"><i class="fas fa-briefcase"></i> <?php echo __('sme_businesses'); ?></a>
            </li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'loans') !== false ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>modules/loans/index.php"><i class="fas fa-wallet"></i> <?php echo __('loan_portfolio'); ?></a>
            </li>
        <?php endif; ?>

        <li class="small text-uppercase px-4 mt-4 mb-2 opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Services</li>
        <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'trainings') !== false ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>modules/trainings/index.php"><i class="fas fa-graduation-cap"></i> <?php echo __('capacity_building'); ?></a>
        </li>

        <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'market') !== false ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>modules/market/index.php"><i class="fas fa-store"></i> <?php echo __('market_linkage'); ?></a>
        </li>

        <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'incubation') !== false ? 'active' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>modules/incubation/index.php"><i class="fas fa-lightbulb"></i> <?php echo __('incubation'); ?></a>
        </li>

        <?php if (isAdmin()): ?>
            <li class="small text-uppercase px-4 mt-4 mb-2 opacity-50 fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Administration</li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'users.php') !== false ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>admin/users.php"><i class="fas fa-user-shield"></i> <?php echo __('user_management'); ?></a>
            </li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'settings.php') !== false || strpos($_SERVER['PHP_SELF'], 'logs.php') !== false ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>admin/settings.php"><i class="fas fa-cog"></i> <?php echo __('system_settings'); ?></a>
            </li>
            <li class="<?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>">
                <a href="<?php echo BASE_URL; ?>reports/index.php"><i class="fas fa-chart-bar"></i> <?php echo __('analytics_hub'); ?></a>
            </li>
        <?php endif; ?>

        <li class="mt-4">
            <a href="<?php echo BASE_URL; ?>logout.php" class="text-danger-emphasis"><i class="fas fa-sign-out-alt"></i> <?php echo __('sign_out'); ?></a>
        </li>
    </ul>
</nav>
<div id="content">

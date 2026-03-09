<?php
require_once 'auth.php';
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - SIDO Prototype</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <script>
        // Apply theme before page renders to prevent flash
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
        <div class="container-fluid px-3">
            <div class="d-flex align-items-center justify-content-between w-100">
                
                <div class="d-flex align-items-center">
                    <!-- Sidebar Toggle for Mobile -->
                    <button type="button" id="sidebarCollapse" class="btn btn-light border d-lg-none me-2">
                        <i class="fas fa-bars"></i>
                    </button>

                    <a class="navbar-brand d-flex align-items-center" href="<?php echo BASE_URL; ?>index.php">
                        <div class="bg-success text-white rounded p-2 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="fas fa-industry small"></i>
                        </div>
                        <span class="fw-bold d-none d-sm-inline" style="font-size: 1.1rem; letter-spacing: -0.5px;">SIDO MANAGEMENT</span>
                        <span class="fw-bold d-inline d-sm-none" style="font-size: 1rem;">SIDO</span>
                    </a>
                </div>
                
                <div class="d-flex align-items-center">
                    <!-- Clock - Desktop Only -->
                    <div class="me-3 d-none d-lg-block">
                        <span id="realtime-clock" class="text-muted small fw-medium"></span>
                    </div>

                    <!-- Language Switcher -->
                    <div class="dropdown me-2">
                        <button class="btn btn-sm btn-light border dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe me-1"></i> <?php echo ($_SESSION['lang'] ?? 'sw') == 'en' ? 'EN' : 'SW'; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item small" href="?lang=sw">Kiswahili</a></li>
                            <li><a class="dropdown-item small" href="?lang=en">English</a></li>
                        </ul>
                    </div>

                    <?php if (isLoggedIn()): ?>
                        <!-- Theme Toggle -->
                        <button id="theme-toggle" class="btn btn-sm btn-light border rounded-circle me-2" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-moon small"></i>
                        </button>

                        <!-- Profile -->
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="rounded-circle border overflow-hidden bg-light shadow-sm" style="width: 32px; height: 32px;">
                                    <?php if (isset($_SESSION['profile_pic']) && $_SESSION['profile_pic']): ?>
                                        <img src="<?php echo BASE_URL . 'uploads/' . $_SESSION['profile_pic']; ?>" class="w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-<?php echo isAdmin() ? 'primary' : (isLoanOfficer() ? 'success' : 'warning'); ?> text-white w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="fas <?php echo isAdmin() ? 'fa-user-shield' : (isLoanOfficer() ? 'fa-user-tie' : 'fa-user-tag'); ?> x-small"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                                <li class="px-3 py-2 border-bottom mb-2 bg-light text-center">
                                    <div class="fw-bold small"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                                    <div class="text-muted x-small"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['role'])); ?></div>
                                </li>
                                <li><a class="dropdown-item small py-2" href="<?php echo BASE_URL; ?>profile.php"><i class="fas fa-user-circle me-2 text-muted"></i> Wasifu Wangu</a></li>
                                <li><a class="dropdown-item small py-2" href="<?php echo BASE_URL; ?>change_password.php"><i class="fas fa-key me-2 text-muted"></i> Badilisha Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item small text-danger py-2" href="<?php echo BASE_URL; ?>logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="btn btn-sm btn-success fw-bold px-3" href="<?php echo BASE_URL; ?>login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div id="wrapper">

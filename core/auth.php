<?php
ob_start();
session_start();

// Language Handling
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'] == 'en' ? 'en' : 'sw';
}
$lang_code = $_SESSION['lang'] ?? 'sw';
$translations = require_once dirname(__DIR__) . "/lang/$lang_code.php";

/**
 * Translates a key to the current language.
 */
function __($key) {
    global $translations;
    return $translations[$key] ?? $key;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isLoanOfficer() {
    return isset($_SESSION['role']) && ($_SESSION['role'] === 'loan_officer' || $_SESSION['role'] === 'admin');
}

function isStaff() {
    return isLoanOfficer();
}

function isEntrepreneur() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'entrepreneur';
}

function redirect($url) {
    if (strpos($url, 'http') === false && strpos($url, '/') !== 0 && defined('BASE_URL')) {
        $url = BASE_URL . $url;
    }
    header("Location: $url");
    ob_end_flush();
    exit();
}

/**
 * Records a user action in the audit logs.
 */
function logAction($action, $module, $details = null) {
    global $pdo;
    $user_id = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    try {
        $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, module, details, ip_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $action, $module, $details, $ip]);
    } catch (Exception $e) {
        // Silently fail to not interrupt user flow
    }
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        die("Unauthorized access. Admin privileges required.");
    }
}

function requireStaff() {
    requireLogin();
    if (!isLoanOfficer()) {
        die("Unauthorized access. Staff privileges required.");
    }
}

/**
 * Simulates sending a notification (SMS/Alert) by saving it to the database.
 */
function sendNotification($user_id, $phone, $message, $type = 'alert') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, phone_number, message, type) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$user_id, $phone, $message, $type]);
    } catch (Exception $e) {
        return false;
    }
}
?>

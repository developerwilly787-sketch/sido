<?php
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
requireLogin();

$training_id = $_GET['id'] ?? '';
if (!$training_id) redirect('index.php');

// Check if entrepreneur profile exists for current user
$stmt = $pdo->prepare("SELECT id FROM entrepreneurs WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$entrepreneur = $stmt->fetch();

if (!$entrepreneur) {
    die("Only registered entrepreneurs can join workshops.");
}

$entrepreneur_id = $entrepreneur['id'];

// Check if already registered
$stmt = $pdo->prepare("SELECT id FROM training_participants WHERE training_id = ? AND entrepreneur_id = ?");
$stmt->execute([$training_id, $entrepreneur_id]);
if ($stmt->fetch()) {
    redirect('index.php?msg=Already registered for this workshop');
}

// Register
$stmt = $pdo->prepare("INSERT INTO training_participants (training_id, entrepreneur_id, attendance_status) VALUES (?, ?, 'registered')");
$stmt->execute([$training_id, $entrepreneur_id]);

redirect('index.php?msg=Successfully registered for the workshop');
?>

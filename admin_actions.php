<?php
session_start();
require_once __DIR__.'/assets/php/db.php';
if (empty($_SESSION['admin_id'])) { header('Location: admin_login.php'); exit; }

$action = $_POST['action'] ?? '';
$studentId = (int)($_POST['student_id'] ?? 0);

if (!$studentId) { header('Location: admin_dashboard.php'); exit; }

if ($action === 'activate') {
    $pdo->prepare("UPDATE futurex_students SET status='active' WHERE id=?")->execute([$studentId]);
} elseif ($action === 'deactivate') {
    $pdo->prepare("UPDATE futurex_students SET status='inactive' WHERE id=?")->execute([$studentId]);
} elseif ($action === 'delete') {
    $pdo->prepare("DELETE FROM futurex_students WHERE id=?")->execute([$studentId]);
}

header('Location: admin_dashboard.php');
exit;

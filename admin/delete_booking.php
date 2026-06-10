<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$bookingId  = (int)($_POST['booking_id']  ?? 0);
$filterDate = trim($_POST['filter_date'] ?? '');

if ($bookingId > 0) {
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
    $stmt->execute([$bookingId]);
}

$redirect = 'dashboard.php?deleted=' . $bookingId;
if ($filterDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterDate)) {
    $redirect .= '&date=' . urlencode($filterDate);
}
header('Location: ' . $redirect);
exit;

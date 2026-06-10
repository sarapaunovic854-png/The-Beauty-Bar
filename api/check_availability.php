<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$date      = trim($_GET['date']       ?? '');
$startTime = trim($_GET['start_time'] ?? '');
$endTime   = trim($_GET['end_time']   ?? '');

if (!$date || !$startTime || !$endTime) {
    echo json_encode(['available' => false, 'error' => 'Nedostaju parametri.']);
    exit;
}

$stmt = $pdo->prepare(
    'SELECT COUNT(*) FROM bookings
     WHERE date = :date
       AND end_time   > :new_start
       AND start_time < :new_end'
);
$stmt->execute([
    ':date'      => $date,
    ':new_start' => strlen($startTime) === 5 ? $startTime . ':00' : $startTime,
    ':new_end'   => strlen($endTime)   === 5 ? $endTime   . ':00' : $endTime,
]);

$count = (int) $stmt->fetchColumn();
echo json_encode(['available' => $count === 0]);

<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

function respond(bool $success, string $message = '', array $extra = []): void
{
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Metoda nije dozvoljena.');
}

/* ---- Read inputs ---- */
$fullName   = trim($_POST['full_name']   ?? '');
$gender     = trim($_POST['gender']      ?? '');
$phone      = trim($_POST['phone']       ?? '');
$date       = trim($_POST['date']        ?? '');
$startTime  = trim($_POST['start_time']  ?? '');
$serviceIds = $_POST['services']         ?? [];

/* ---- Required field check ---- */
if (!$fullName || !$gender || !$phone || !$date || !$startTime || empty($serviceIds)) {
    respond(false, 'Sva polja su obavezna. Molimo popunite celu formu.');
}

/* ---- Name ---- */
if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 100) {
    respond(false, 'Ime mora imati između 3 i 100 karaktera.');
}

/* ---- Gender ---- */
$allowedGenders = ['Ženski', 'Muški', 'Ostalo'];
if (!in_array($gender, $allowedGenders, true)) {
    respond(false, 'Nevažeći pol.');
}

/* ---- Phone (Serbian formats: 06x, 07x, +381…) ---- */
$phoneClean = preg_replace('/[\s\-()]/', '', $phone);
if (!preg_match('/^(\+381|0)[0-9]{8,9}$/', $phoneClean)) {
    respond(false, 'Neispravan format broja telefona. Primer: 0601234567');
}

/* ---- Date format & not in past ---- */
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    respond(false, 'Neispravan format datuma.');
}
$today       = new DateTimeImmutable('today');
$bookingDate = DateTimeImmutable::createFromFormat('Y-m-d', $date);
if (!$bookingDate || $bookingDate < $today) {
    respond(false, 'Nije moguće zakazati termin u prošlosti.');
}

/* ---- Time format ---- */
if (!preg_match('/^\d{2}:\d{2}$/', $startTime)) {
    respond(false, 'Neispravan format vremena.');
}
[$startH, $startM] = array_map('intval', explode(':', $startTime));
$startMinutes = $startH * 60 + $startM;

/* ---- Working hours: start must be 08:00–19:30 (latest useful start) ---- */
if ($startMinutes < 480 || $startMinutes > 19 * 60 + 30) {
    respond(false, 'Radno vreme je od 08:00 do 20:00. Početak termina mora biti do 19:30.');
}

/* ---- Booking not in the past (if today, check hour) ---- */
$now = new DateTimeImmutable('now');
$bookingStart = DateTimeImmutable::createFromFormat('Y-m-d H:i', $date . ' ' . $startTime);
if ($bookingStart <= $now) {
    respond(false, 'Nije moguće zakazati termin u prošlosti.');
}

/* ---- Validate service IDs ---- */
$serviceIds = array_values(array_unique(array_filter(array_map('intval', (array)$serviceIds))));
if (empty($serviceIds)) {
    respond(false, 'Odaberite najmanje jednu uslugu.');
}

$placeholders = implode(',', array_fill(0, count($serviceIds), '?'));
$stmt = $pdo->prepare("SELECT id, price, duration FROM services WHERE id IN ($placeholders)");
$stmt->execute($serviceIds);
$services = $stmt->fetchAll();

if (count($services) !== count($serviceIds)) {
    respond(false, 'Jedna ili više izabranih usluga ne postoji.');
}

$totalDuration = (int) array_sum(array_column($services, 'duration'));
$totalPrice    = array_sum(array_column($services, 'price'));

/* ---- End time & working hours end check ---- */
$endMinutes = $startMinutes + $totalDuration;
if ($endMinutes > 20 * 60) {
    respond(false, 'Ukupno trajanje izlazi van radnog vremena (do 20:00). Odaberite ranije vreme ili manje usluga.');
}
$endTime = sprintf('%02d:%02d', intdiv($endMinutes, 60), $endMinutes % 60);

/* ---- Overlap check ---- */
$overlapStmt = $pdo->prepare(
    'SELECT id FROM bookings
     WHERE date = :date
       AND end_time   > :new_start
       AND start_time < :new_end
     LIMIT 1'
);
$overlapStmt->execute([
    ':date'      => $date,
    ':new_start' => $startTime . ':00',
    ':new_end'   => $endTime   . ':00',
]);
if ($overlapStmt->fetch()) {
    respond(false, 'Izabrani termin se preklapa sa već postojećom rezervacijom. Molimo odaberite drugo vreme.');
}

/* ---- Insert booking ---- */
$pdo->beginTransaction();
try {
    $ins = $pdo->prepare(
        'INSERT INTO bookings
             (full_name, gender, phone, date, start_time, end_time, total_duration, total_price)
         VALUES (:fn, :g, :ph, :dt, :st, :et, :td, :tp)'
    );
    $ins->execute([
        ':fn' => $fullName,
        ':g'  => $gender,
        ':ph' => $phone,
        ':dt' => $date,
        ':st' => $startTime . ':00',
        ':et' => $endTime   . ':00',
        ':td' => $totalDuration,
        ':tp' => $totalPrice,
    ]);
    $bookingId = (int) $pdo->lastInsertId();

    $insService = $pdo->prepare(
        'INSERT INTO booking_services (booking_id, service_id) VALUES (?, ?)'
    );
    foreach ($serviceIds as $sid) {
        $insService->execute([$bookingId, $sid]);
    }

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    respond(false, 'Došlo je do greške pri čuvanju rezervacije. Pokušajte ponovo.');
}

respond(true, 'Rezervacija uspešno kreirana!', [
    'booking_id' => $bookingId,
    'end_time'   => $endTime,
    'total_price' => number_format($totalPrice, 0, '.', '.'),
]);

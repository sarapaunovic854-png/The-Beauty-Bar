<?php
declare(strict_types=1);
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/db.php';

/* ── Filters ──────────────────────────────────────────────── */
$filterDate = trim($_GET['date'] ?? '');

/* ── Fetch bookings ───────────────────────────────────────── */
if ($filterDate && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filterDate)) {
    $stmt = $pdo->prepare(
        'SELECT b.*, GROUP_CONCAT(s.name ORDER BY s.id SEPARATOR \', \') AS services_list
         FROM bookings b
         LEFT JOIN booking_services bs ON b.id = bs.booking_id
         LEFT JOIN services s ON bs.service_id = s.id
         WHERE b.date = ?
         GROUP BY b.id
         ORDER BY b.start_time'
    );
    $stmt->execute([$filterDate]);
} else {
    $stmt = $pdo->query(
        'SELECT b.*, GROUP_CONCAT(s.name ORDER BY s.id SEPARATOR \', \') AS services_list
         FROM bookings b
         LEFT JOIN booking_services bs ON b.id = bs.booking_id
         LEFT JOIN services s ON bs.service_id = s.id
         GROUP BY b.id
         ORDER BY b.date, b.start_time'
    );
}
$bookings = $stmt->fetchAll();

/* ── Stats ────────────────────────────────────────────────── */
$totalBookings  = (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
$todayBookings  = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE date = CURDATE()')->fetchColumn();
$totalRevenue   = (float)($pdo->query('SELECT COALESCE(SUM(total_price),0) FROM bookings')->fetchColumn());
$upcomingCount  = (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE date >= CURDATE()')->fetchColumn();

/* ── Delete notification ─────────────────────────────────── */
$deleted = $_GET['deleted'] ?? '';

/* ── Helpers ──────────────────────────────────────────────── */
function formatTime(string $t): string {
    return substr($t, 0, 5);
}
function formatDateSr(string $d): string {
    $ts = strtotime($d);
    $days = ['Ned','Pon','Uto','Sre','Čet','Pet','Sub'];
    $months = ['','Jan','Feb','Mar','Apr','Maj','Jun','Jul','Avg','Sep','Okt','Nov','Dec'];
    return $days[date('w', $ts)] . ', ' . date('j', $ts) . '. ' . $months[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
function formatDuration(int $mins): string {
    $h = intdiv($mins, 60); $m = $mins % 60;
    if ($h === 0) return "{$m} min";
    return $m > 0 ? "{$h}h {$m}min" : "{$h}h";
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – The Beauty Bar Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar__brand">
            <p class="sidebar__logo">THE<br>BEAUTY BAR</p>
            <p class="sidebar__label">Admin Panel</p>
        </div>
        <nav class="sidebar__nav">
            <a href="dashboard.php" class="sidebar__link sidebar__link--active">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                Rezervacije
            </a>
            <a href="../index.php" class="sidebar__link" target="_blank">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                Pogledaj sajt
            </a>
        </nav>
        <div class="sidebar__footer">
            <a href="logout.php" class="sidebar__logout">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Odjavi se
            </a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title">Rezervacije</h1>
                <p class="admin-page-sub"><?= $filterDate ? 'Filtrirano za: <strong>' . htmlspecialchars(formatDateSr($filterDate)) . '</strong>' : 'Sve rezervacije' ?></p>
            </div>
            <a href="../index.php#booking" target="_blank" class="btn-admin-primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Nova rezervacija
            </a>
        </div>

        <!-- NOTIFICATIONS -->
        <?php if ($deleted): ?>
        <div class="alert alert--success">Rezervacija #<?= (int)$deleted ?> je uspešno obrisana.</div>
        <?php endif; ?>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div>
                    <p class="stat-card__value"><?= $totalBookings ?></p>
                    <p class="stat-card__label">Ukupno rezervacija</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--green">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div>
                    <p class="stat-card__value"><?= $todayBookings ?></p>
                    <p class="stat-card__label">Danas</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--purple">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                </div>
                <div>
                    <p class="stat-card__value"><?= $upcomingCount ?></p>
                    <p class="stat-card__label">Predstojeći</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon stat-card__icon--gold">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                </div>
                <div>
                    <p class="stat-card__value"><?= number_format($totalRevenue, 0, '.', '.') ?> RSD</p>
                    <p class="stat-card__label">Ukupan prihod</p>
                </div>
            </div>
        </div>

        <!-- FILTER -->
        <div class="filter-bar">
            <form method="GET" class="filter-form">
                <label for="filter-date">Filtriraj po datumu</label>
                <input type="date" id="filter-date" name="date"
                       value="<?= htmlspecialchars($filterDate) ?>"
                       onchange="this.form.submit()">
                <?php if ($filterDate): ?>
                    <a href="dashboard.php" class="btn-clear-filter">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        Ukloni filter
                    </a>
                <?php endif; ?>
            </form>
            <p class="filter-count">
                Prikazano: <strong><?= count($bookings) ?></strong> rezervacija
            </p>
        </div>

        <!-- TABLE -->
        <?php if (empty($bookings)): ?>
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <h3>Nema rezervacija</h3>
                <p>Za odabrani datum nema zakazanih termina.</p>
            </div>
        <?php else: ?>
        <div class="table-wrap">
            <table class="bookings-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Klijent</th>
                        <th>Kontakt</th>
                        <th>Datum</th>
                        <th>Vreme</th>
                        <th>Usluge</th>
                        <th>Trajanje</th>
                        <th>Cena</th>
                        <th>Akcija</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                    <?php
                        $isPast = strtotime($b['date']) < strtotime('today');
                        $isToday = $b['date'] === date('Y-m-d');
                    ?>
                    <tr class="<?= $isPast ? 'row--past' : ($isToday ? 'row--today' : '') ?>">
                        <td class="td-id"><?= $b['id'] ?></td>
                        <td class="td-name">
                            <strong><?= htmlspecialchars($b['full_name']) ?></strong>
                            <span class="gender-badge"><?= htmlspecialchars($b['gender']) ?></span>
                        </td>
                        <td class="td-phone"><?= htmlspecialchars($b['phone']) ?></td>
                        <td class="td-date">
                            <?php if ($isToday): ?>
                                <span class="badge badge--today">Danas</span>
                            <?php elseif ($isPast): ?>
                                <span class="text-muted"><?= htmlspecialchars(formatDateSr($b['date'])) ?></span>
                            <?php else: ?>
                                <?= htmlspecialchars(formatDateSr($b['date'])) ?>
                            <?php endif; ?>
                        </td>
                        <td class="td-time">
                            <span class="time-block">
                                <?= htmlspecialchars(formatTime($b['start_time'])) ?>
                                <span>–</span>
                                <?= htmlspecialchars(formatTime($b['end_time'])) ?>
                            </span>
                        </td>
                        <td class="td-services">
                            <span class="services-text"><?= htmlspecialchars($b['services_list'] ?? '—') ?></span>
                        </td>
                        <td class="td-duration"><?= formatDuration((int)$b['total_duration']) ?></td>
                        <td class="td-price">
                            <strong><?= number_format((float)$b['total_price'], 0, '.', '.') ?> RSD</strong>
                        </td>
                        <td class="td-actions">
                            <button class="btn-delete"
                                    data-id="<?= $b['id'] ?>"
                                    data-name="<?= htmlspecialchars($b['full_name'], ENT_QUOTES) ?>"
                                    data-date="<?= htmlspecialchars(formatDateSr($b['date'])) ?>"
                                    title="Obriši rezervaciju">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </main>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal-overlay" id="delete-modal" hidden>
    <div class="modal-box">
        <div class="modal-box__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <h3>Obriši rezervaciju</h3>
        <p id="delete-modal-text">Da li ste sigurni da želite da obrišete ovu rezervaciju?</p>
        <div class="modal-box__actions">
            <button class="btn-cancel" id="delete-cancel">Otkaži</button>
            <form method="POST" action="delete_booking.php" id="delete-form">
                <input type="hidden" name="booking_id" id="delete-booking-id">
                <input type="hidden" name="filter_date" value="<?= htmlspecialchars($filterDate) ?>">
                <button type="submit" class="btn-delete-confirm">Obriši</button>
            </form>
        </div>
    </div>
</div>

<script>
/* Delete confirmation modal */
const deleteModal  = document.getElementById('delete-modal');
const deleteText   = document.getElementById('delete-modal-text');
const deleteIdInput = document.getElementById('delete-booking-id');

document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', () => {
        const id   = btn.dataset.id;
        const name = btn.dataset.name;
        const date = btn.dataset.date;
        deleteIdInput.value = id;
        deleteText.textContent = `Obrišite rezervaciju #${id} za ${name} (${date})?`;
        deleteModal.hidden = false;
    });
});

document.getElementById('delete-cancel').addEventListener('click', () => {
    deleteModal.hidden = true;
});
deleteModal.addEventListener('click', e => {
    if (e.target === deleteModal) deleteModal.hidden = true;
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') deleteModal.hidden = true;
});
</script>
</body>
</html>

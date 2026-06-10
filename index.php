<?php
declare(strict_types=1);
require_once __DIR__ . '/config/db.php';

/* Fetch all services grouped by category */
$stmt = $pdo->query('SELECT id, name, price, duration, category FROM services ORDER BY category, id');
$allServices = $stmt->fetchAll();

$servicesByCategory = [];
$servicesJson = [];
foreach ($allServices as $svc) {
    $servicesByCategory[$svc['category']][] = $svc;
    $servicesJson[$svc['id']] = [
        'name'     => $svc['name'],
        'price'    => (float)$svc['price'],
        'duration' => (int)$svc['duration'],
    ];
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="The Beauty Bar – premium beauty salon u Beogradu. Manikir, pedikir, tretmani lica, šminkanje. Zakažite termin online.">
    <title>The Beauty Bar – Premium Beauty Salon</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ========================================================
     NAVIGATION
     ======================================================== -->
<header class="site-header" id="site-header">
    <nav class="nav container">
        <a href="#hero" class="nav__logo">THE BEAUTY BAR</a>
        <button class="nav__toggle" id="nav-toggle" aria-label="Otvori meni" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
        <ul class="nav__links" id="nav-links">
            <li><a href="#services" class="nav__link">Usluge</a></li>
            <li><a href="#about"    class="nav__link">O nama</a></li>
            <li><a href="#testimonials" class="nav__link">Utisci</a></li>
            <li><a href="#booking"  class="nav__link nav__link--cta">Rezervacija</a></li>
        </ul>
    </nav>
</header>

<!-- ========================================================
     HERO
     ======================================================== -->
<section class="hero" id="hero">
    <div class="hero__overlay"></div>
    <div class="hero__content container">
        <p class="hero__eyebrow">Premium Beauty Salon</p>
        <h1 class="hero__title">
            <span class="hero__title-the">The</span>
            <span class="hero__title-name">Beauty Bar</span>
        </h1>
        <p class="hero__subtitle">Vaš prostor za lepotu, opuštanje i savršen izgled.</p>
        <div class="hero__actions">
            <a href="#booking" class="btn btn--primary">Zakažite Termin</a>
            <a href="#services" class="btn btn--ghost">Naše Usluge</a>
        </div>
        <div class="hero__badge">
            <span>Pon – Sub</span>
            <span class="hero__badge-sep">·</span>
            <span>08:00 – 20:00</span>
        </div>
    </div>
    <div class="hero__scroll-hint">
        <span></span>
    </div>
</section>

<!-- ========================================================
     SERVICES
     ======================================================== -->
<section class="services section" id="services">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Šta nudimo</p>
            <h2 class="section-title">Naše Usluge</h2>
            <p class="section-subtitle">Odaberite uslugu i prepustite se iskustvu vrhunske nege.</p>
        </div>

        <?php foreach ($servicesByCategory as $category => $services): ?>
        <div class="services__group">
            <h3 class="services__category"><?= htmlspecialchars($category) ?></h3>
            <div class="services__grid">
                <?php foreach ($services as $svc): ?>
                <div class="service-card">
                    <div class="service-card__body">
                        <h4 class="service-card__name"><?= htmlspecialchars($svc['name']) ?></h4>
                        <div class="service-card__meta">
                            <span class="service-card__duration">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <?= $svc['duration'] >= 60
                                    ? intdiv($svc['duration'], 60) . 'h' . ($svc['duration'] % 60 ? ' ' . $svc['duration'] % 60 . 'min' : '')
                                    : $svc['duration'] . ' min' ?>
                            </span>
                            <span class="service-card__price"><?= number_format((float)$svc['price'], 0, '.', '.') ?> RSD</span>
                        </div>
                    </div>
                    <div class="service-card__action">
                        <a href="#booking" class="service-card__book">Zakaži →</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ========================================================
     ABOUT
     ======================================================== -->
<section class="about section section--alt" id="about">
    <div class="container">
        <div class="about__layout">
            <div class="about__image-wrap">
                <div class="about__image-frame">
                    <div class="about__image-placeholder">
                        <svg viewBox="0 0 200 240" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="200" height="240" fill="#EAE7E4"/>
                            <circle cx="100" cy="80" r="35" fill="#D9B8AD" opacity="0.5"/>
                            <rect x="50" y="130" width="100" height="6" rx="3" fill="#D9B8AD" opacity="0.4"/>
                            <rect x="65" y="148" width="70" height="4" rx="2" fill="#D9B8AD" opacity="0.3"/>
                            <rect x="75" y="163" width="50" height="4" rx="2" fill="#D9B8AD" opacity="0.3"/>
                            <path d="M85 195 Q100 185 115 195 Q125 200 120 210 Q115 218 100 220 Q85 218 80 210 Q75 200 85 195Z" fill="#D9B8AD" opacity="0.4"/>
                        </svg>
                    </div>
                    <div class="about__image-deco"></div>
                </div>
            </div>
            <div class="about__content">
                <p class="section-eyebrow">O nama</p>
                <h2 class="section-title">Gde lepota<br><em>postaje umetnost</em></h2>
                <p class="about__text">
                    The Beauty Bar je premium beauty salon posvećen savršenoj nezi i opuštajućem iskustvu.
                    Naš tim stručnih kozmetičara koristi isključivo prvoklasne proizvode kako bi svaka poseta
                    bila nezaboravna.
                </p>
                <p class="about__text">
                    Verujemo da svaka osoba zaslužuje da se oseća izuzetno lepo. Zato kombinujemo najnovije
                    tehnike sa toplom, personalizovanom uslugom – jer kod nas nije samo lepota važna, već i
                    vaše opšte blagostanje.
                </p>
                <ul class="about__features">
                    <li>
                        <span class="about__feature-icon">✦</span>
                        <div>
                            <strong>Profesionalni tim</strong>
                            <p>Sertifikovani kozmetičari sa godinama iskustva</p>
                        </div>
                    </li>
                    <li>
                        <span class="about__feature-icon">✦</span>
                        <div>
                            <strong>Premium proizvodi</strong>
                            <p>Isključivo prvoklasne internacionalne marke</p>
                        </div>
                    </li>
                    <li>
                        <span class="about__feature-icon">✦</span>
                        <div>
                            <strong>Luksuzno okruženje</strong>
                            <p>Pažljivo dizajniran prostor za vaš komfor</p>
                        </div>
                    </li>
                </ul>
                <a href="#booking" class="btn btn--primary">Zakažite Danas</a>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     TESTIMONIALS
     ======================================================== -->
<section class="testimonials section" id="testimonials">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Utisci</p>
            <h2 class="section-title">Šta kažu naše klijentice</h2>
        </div>
        <div class="testimonials__grid">
            <div class="testimonial-card">
                <div class="testimonial-card__stars">★★★★★</div>
                <blockquote class="testimonial-card__quote">
                    "Apsolutno oduševljena uslugom! Manikir je trajao duže nego ikad a gel lak izgleda
                    savršeno. Prijatno osoblje i opuštajuća atmosfera. Definitivno se vraćam!"
                </blockquote>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar">AJ</div>
                    <div>
                        <strong>Ana Jovanović</strong>
                        <span>Redovna klijentica</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card testimonial-card--featured">
                <div class="testimonial-card__stars">★★★★★</div>
                <blockquote class="testimonial-card__quote">
                    "The Beauty Bar je pronašao savršenu ravnotežu između luksuznog iskustva i pristupačnih
                    cena. Tretman lica me je potpuno obnovio. Osoblje je izuzetno stručno i pažljivo."
                </blockquote>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar">MP</div>
                    <div>
                        <strong>Milica Petrović</strong>
                        <span>Klijentica od 2023.</span>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-card__stars">★★★★★</div>
                <blockquote class="testimonial-card__quote">
                    "Večernje šminkanje za svadbu – bila sam oduševljena! Makeup je trajao čitavu noć.
                    Online rezervacija je super jednostavna. Toplo preporučujem svima!"
                </blockquote>
                <div class="testimonial-card__author">
                    <div class="testimonial-card__avatar">SL</div>
                    <div>
                        <strong>Sofija Lazić</strong>
                        <span>Klijentica</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     BOOKING FORM
     ======================================================== -->
<section class="booking section section--alt" id="booking">
    <div class="container">
        <div class="section-header">
            <p class="section-eyebrow">Online rezervacija</p>
            <h2 class="section-title">Zakažite Vaš Termin</h2>
            <p class="section-subtitle">Popunite formu i potvrdite termin za nekoliko sekundi.</p>
        </div>

        <div class="booking__layout">
            <!-- FORM -->
            <div class="booking__form-wrap">
                <form id="booking-form" novalidate>
                    <!-- Personal info -->
                    <fieldset class="form-section">
                        <legend class="form-section__title">Lični podaci</legend>
                        <div class="form-row form-row--2">
                            <div class="form-group">
                                <label for="full_name">Ime i prezime <span class="req">*</span></label>
                                <input type="text" id="full_name" name="full_name"
                                       placeholder="Ana Jovanović" autocomplete="name" required
                                       minlength="3" maxlength="100">
                                <span class="form-error" id="err-full_name"></span>
                            </div>
                            <div class="form-group">
                                <label for="gender">Pol <span class="req">*</span></label>
                                <select id="gender" name="gender" required>
                                    <option value="">— Odaberite —</option>
                                    <option value="Ženski">Ženski</option>
                                    <option value="Muški">Muški</option>
                                    <option value="Ostalo">Ostalo</option>
                                </select>
                                <span class="form-error" id="err-gender"></span>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Broj telefona <span class="req">*</span></label>
                                <input type="tel" id="phone" name="phone"
                                       placeholder="0601234567" autocomplete="tel" required>
                                <span class="form-hint">Format: 06x ili 07x xxxxxxxx</span>
                                <span class="form-error" id="err-phone"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Date & time -->
                    <fieldset class="form-section">
                        <legend class="form-section__title">Datum i vreme</legend>
                        <div class="form-row form-row--2">
                            <div class="form-group">
                                <label for="date">Datum <span class="req">*</span></label>
                                <input type="date" id="date" name="date" required>
                                <span class="form-error" id="err-date"></span>
                            </div>
                            <div class="form-group">
                                <label for="start_time">Početak termina <span class="req">*</span></label>
                                <select id="start_time" name="start_time" required>
                                    <option value="">— Odaberite —</option>
                                    <?php
                                    for ($h = 8; $h < 20; $h++) {
                                        foreach ([0, 30] as $m) {
                                            $time = sprintf('%02d:%02d', $h, $m);
                                            echo "<option value=\"$time\">$time</option>\n";
                                        }
                                    }
                                    ?>
                                </select>
                                <span class="form-error" id="err-start_time"></span>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Services -->
                    <fieldset class="form-section">
                        <legend class="form-section__title">Izaberite usluge <span class="req">*</span></legend>
                        <span class="form-error" id="err-services"></span>
                        <div class="services-selector">
                            <?php foreach ($servicesByCategory as $category => $services): ?>
                            <div class="services-selector__group">
                                <h4 class="services-selector__category"><?= htmlspecialchars($category) ?></h4>
                                <?php foreach ($services as $svc): ?>
                                <label class="service-checkbox-item" data-id="<?= $svc['id'] ?>">
                                    <input type="checkbox"
                                           name="services[]"
                                           value="<?= $svc['id'] ?>"
                                           class="service-cb"
                                           data-price="<?= (float)$svc['price'] ?>"
                                           data-duration="<?= (int)$svc['duration'] ?>"
                                           data-name="<?= htmlspecialchars($svc['name']) ?>">
                                    <span class="service-checkbox-item__box"></span>
                                    <span class="service-checkbox-item__name"><?= htmlspecialchars($svc['name']) ?></span>
                                    <span class="service-checkbox-item__meta">
                                        <span class="service-checkbox-item__dur">
                                            <?= $svc['duration'] >= 60
                                                ? intdiv($svc['duration'], 60) . 'h' . ($svc['duration'] % 60 ? ' ' . $svc['duration'] % 60 . 'min' : '')
                                                : $svc['duration'] . ' min' ?>
                                        </span>
                                        <span class="service-checkbox-item__price"><?= number_format((float)$svc['price'], 0, '.', '.') ?> RSD</span>
                                    </span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <div class="form-submit-wrap">
                        <button type="submit" class="btn btn--primary btn--full" id="submit-btn">
                            <span class="btn__text">Potvrdi Rezervaciju</span>
                            <span class="btn__loader" aria-hidden="true"></span>
                        </button>
                        <p class="form-disclaimer">* Obavezna polja. Rezervacija podleže potvrdi.</p>
                    </div>
                </form>
            </div>

            <!-- SUMMARY -->
            <div class="booking__summary" id="booking-summary">
                <div class="summary-card">
                    <h3 class="summary-card__title">Pregled rezervacije</h3>

                    <div class="summary-empty" id="summary-empty">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        <p>Odaberite usluge i vreme da vidite pregled rezervacije.</p>
                    </div>

                    <div class="summary-content" id="summary-content" hidden>
                        <ul class="summary-services" id="summary-services-list"></ul>

                        <div class="summary-divider"></div>

                        <div class="summary-row">
                            <span>Ukupno trajanje</span>
                            <strong id="sum-duration">—</strong>
                        </div>
                        <div class="summary-row summary-row--time">
                            <span>Vreme termina</span>
                            <strong id="sum-time-range">—</strong>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row summary-row--total">
                            <span>Ukupna cena</span>
                            <strong id="sum-price">—</strong>
                        </div>

                        <div class="summary-warning" id="sum-warning" hidden>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            <span id="sum-warning-text"></span>
                        </div>
                    </div>
                </div>

                <div class="salon-info-card">
                    <h4>Kontakt & Lokacija</h4>
                    <p>📍 Knez Mihailova 12, Beograd</p>
                    <p>📞 011 123 4567</p>
                    <p>🕐 Pon–Sub: 08:00–20:00</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================
     FOOTER
     ======================================================== -->
<footer class="footer">
    <div class="container">
        <div class="footer__layout">
            <div class="footer__brand">
                <p class="footer__logo">THE BEAUTY BAR</p>
                <p class="footer__tagline">Vaš prostor za lepotu i opuštanje.</p>
                <div class="footer__social">
                    <a href="#" class="footer__social-link" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="#" class="footer__social-link" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                </div>
            </div>
            <div class="footer__col">
                <h5>Usluge</h5>
                <ul>
                    <li><a href="#services">Manikir</a></li>
                    <li><a href="#services">Pedikir</a></li>
                    <li><a href="#services">Tretmani lica</a></li>
                    <li><a href="#services">Šminkanje</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h5>Brze veze</h5>
                <ul>
                    <li><a href="#about">O nama</a></li>
                    <li><a href="#testimonials">Utisci</a></li>
                    <li><a href="#booking">Rezervacija</a></li>
                    <li><a href="admin/login.php">Admin</a></li>
                </ul>
            </div>
            <div class="footer__col">
                <h5>Radno vreme</h5>
                <ul class="footer__hours">
                    <li><span>Pon – Pet</span><span>08:00 – 20:00</span></li>
                    <li><span>Subota</span><span>09:00 – 18:00</span></li>
                    <li><span>Nedelja</span><span>Zatvoreno</span></li>
                </ul>
            </div>
        </div>
        <div class="footer__bottom">
            <p>&copy; <?= date('Y') ?> The Beauty Bar. Sva prava zadržana.</p>
        </div>
    </div>
</footer>

<!-- ========================================================
     SUCCESS MODAL
     ======================================================== -->
<div class="modal-overlay" id="success-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" hidden>
    <div class="modal">
        <div class="modal__icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        </div>
        <h3 class="modal__title" id="modal-title">Rezervacija potvrđena!</h3>
        <p class="modal__message" id="modal-message">Vaš termin je uspešno zakazan. Vidimo se uskoro!</p>
        <div class="modal__details" id="modal-details"></div>
        <button class="btn btn--primary" id="modal-close">Zatvori</button>
    </div>
</div>

<script>
// Pass PHP services data to JS
const SERVICES_DATA = <?= json_encode($servicesJson, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/booking.js"></script>
</body>
</html>

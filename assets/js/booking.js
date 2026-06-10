/* ============================================================
   The Beauty Bar – Booking Form Logic
   Pure vanilla JS, no dependencies
   ============================================================ */

'use strict';

/* ── Nav scroll behaviour ─────────────────────────────────── */
const header = document.getElementById('site-header');
window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 40);
}, { passive: true });

/* ── Mobile nav toggle ────────────────────────────────────── */
const navToggle = document.getElementById('nav-toggle');
const navLinks  = document.getElementById('nav-links');

navToggle.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    navToggle.classList.toggle('open', isOpen);
    navToggle.setAttribute('aria-expanded', String(isOpen));
});

navLinks.querySelectorAll('.nav__link').forEach(link => {
    link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navToggle.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
    });
});

/* ── Booking form ─────────────────────────────────────────── */
const form        = document.getElementById('booking-form');
const dateInput   = document.getElementById('date');
const timeSelect  = document.getElementById('start_time');
const submitBtn   = document.getElementById('submit-btn');
const successModal = document.getElementById('success-modal');
const modalClose  = document.getElementById('modal-close');

/* Set minimum date to today */
const today = new Date();
const yyyy  = today.getFullYear();
const mm    = String(today.getMonth() + 1).padStart(2, '0');
const dd    = String(today.getDate()).padStart(2, '0');
dateInput.setAttribute('min', `${yyyy}-${mm}-${dd}`);

/* ── Live summary calculation ─────────────────────────────── */
function getCheckedServices() {
    return [...document.querySelectorAll('.service-cb:checked')];
}

function formatDuration(minutes) {
    if (minutes === 0) return '—';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    if (h === 0) return `${m} min`;
    return m > 0 ? `${h}h ${m}min` : `${h}h`;
}

function minutesToTime(minutes) {
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
}

function timeToMinutes(timeStr) {
    if (!timeStr) return null;
    const [h, m] = timeStr.split(':').map(Number);
    return h * 60 + m;
}

function updateSummary() {
    const checked       = getCheckedServices();
    const summaryEmpty  = document.getElementById('summary-empty');
    const summaryContent = document.getElementById('summary-content');
    const sumServicesList = document.getElementById('summary-services-list');
    const sumDuration   = document.getElementById('sum-duration');
    const sumTimeRange  = document.getElementById('sum-time-range');
    const sumPrice      = document.getElementById('sum-price');
    const sumWarning    = document.getElementById('sum-warning');
    const sumWarningTxt = document.getElementById('sum-warning-text');

    /* Update checkbox item visual state */
    document.querySelectorAll('.service-checkbox-item').forEach(label => {
        const cb = label.querySelector('.service-cb');
        label.classList.toggle('selected', cb.checked);
    });

    if (checked.length === 0 && !dateInput.value && !timeSelect.value) {
        summaryEmpty.hidden  = false;
        summaryContent.hidden = true;
        return;
    }

    summaryEmpty.hidden  = true;
    summaryContent.hidden = false;

    /* Build services list */
    sumServicesList.innerHTML = '';
    let totalPrice    = 0;
    let totalDuration = 0;

    checked.forEach(cb => {
        const price    = parseFloat(cb.dataset.price);
        const duration = parseInt(cb.dataset.duration, 10);
        totalPrice    += price;
        totalDuration += duration;

        const li = document.createElement('li');
        li.innerHTML = `
            <span>${escapeHtml(cb.dataset.name)}</span>
            <span class="price">${formatPrice(price)} RSD</span>
        `;
        sumServicesList.appendChild(li);
    });

    sumDuration.textContent = formatDuration(totalDuration);
    sumPrice.textContent    = `${formatPrice(totalPrice)} RSD`;

    /* Time range */
    const startMins = timeToMinutes(timeSelect.value);
    if (startMins !== null && totalDuration > 0) {
        const endMins    = startMins + totalDuration;
        const endTimeStr = minutesToTime(endMins);
        sumTimeRange.textContent = `${timeSelect.value} – ${endTimeStr}`;

        /* Warning: end time after 20:00 */
        if (endMins > 20 * 60) {
            sumWarning.hidden  = false;
            sumWarningTxt.textContent =
                `Termin završava u ${endTimeStr}, što je posle radnog vremena (20:00). ` +
                `Odaberite ranije vreme ili manje usluga.`;
        } else {
            sumWarning.hidden = true;
        }
    } else {
        sumTimeRange.textContent = checked.length > 0 ? 'Odaberite vreme' : '—';
        sumWarning.hidden = true;
    }
}

/* Format price with Serbian thousands separator */
function formatPrice(num) {
    return Math.round(num).toLocaleString('sr-RS');
}

function escapeHtml(str) {
    const el = document.createElement('div');
    el.textContent = str;
    return el.innerHTML;
}

/* Attach listeners to service checkboxes & time/date inputs */
document.querySelectorAll('.service-cb').forEach(cb => {
    cb.addEventListener('change', updateSummary);
});
dateInput.addEventListener('change', updateSummary);
timeSelect.addEventListener('change', updateSummary);

/* Initial run */
updateSummary();

/* ── Client-side validation ───────────────────────────────── */
function setError(fieldId, message) {
    const el = document.getElementById('err-' + fieldId);
    if (el) el.textContent = message;
    const input = document.getElementById(fieldId) || document.querySelector(`[name="${fieldId}"]`);
    if (input) input.classList.add('is-invalid');
}
function clearError(fieldId) {
    const el = document.getElementById('err-' + fieldId);
    if (el) el.textContent = '';
    const input = document.getElementById(fieldId);
    if (input) { input.classList.remove('is-invalid'); }
}
function clearAllErrors() {
    document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
}

function validateForm() {
    clearAllErrors();
    let valid = true;

    const fullName  = document.getElementById('full_name').value.trim();
    const gender    = document.getElementById('gender').value;
    const phone     = document.getElementById('phone').value.trim();
    const date      = dateInput.value;
    const startTime = timeSelect.value;
    const services  = getCheckedServices();

    if (fullName.length < 3) {
        setError('full_name', 'Unesite ime i prezime (min. 3 karaktera).');
        valid = false;
    }
    if (!gender) {
        setError('gender', 'Izaberite pol.');
        valid = false;
    }
    const phoneClean = phone.replace(/[\s\-()+]/g, '');
    if (!/^(0|\+381)[0-9]{8,9}$/.test(phoneClean)) {
        setError('phone', 'Unesite ispravan broj telefona. Primer: 0601234567');
        valid = false;
    }
    if (!date) {
        setError('date', 'Odaberite datum.');
        valid = false;
    } else {
        const selectedDate = new Date(date);
        const todayDate    = new Date();
        todayDate.setHours(0, 0, 0, 0);
        if (selectedDate < todayDate) {
            setError('date', 'Datum ne može biti u prošlosti.');
            valid = false;
        }
    }
    if (!startTime) {
        setError('start_time', 'Odaberite vreme početka.');
        valid = false;
    }
    if (services.length === 0) {
        setError('services', 'Odaberite najmanje jednu uslugu.');
        valid = false;
    } else {
        /* Check end time client-side */
        const totalDuration = services.reduce((sum, cb) => sum + parseInt(cb.dataset.duration, 10), 0);
        const startMins     = timeToMinutes(startTime);
        if (startMins !== null && startMins + totalDuration > 20 * 60) {
            setError('services', 'Termin prelazi radno vreme (20:00). Odaberite ranije vreme ili manje usluga.');
            valid = false;
        }
    }

    return valid;
}

/* ── Form submit ──────────────────────────────────────────── */
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!validateForm()) {
        /* Scroll to first error */
        const firstError = form.querySelector('.is-invalid');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return;
    }

    /* Loading state */
    submitBtn.classList.add('btn--loading');
    submitBtn.disabled = true;

    try {
        const response = await fetch('api/book_appointment.php', {
            method: 'POST',
            body: new FormData(form),
        });

        if (!response.ok) throw new Error('HTTP ' + response.status);
        const data = await response.json();

        if (data.success) {
            showSuccessModal(data);
            form.reset();
            updateSummary();
            clearAllErrors();
        } else {
            /* Show server error prominently */
            showFormAlert(data.message || 'Došlo je do greške. Pokušajte ponovo.');
        }
    } catch (err) {
        showFormAlert('Greška u komunikaciji sa serverom. Proverite internet konekciju.');
    } finally {
        submitBtn.classList.remove('btn--loading');
        submitBtn.disabled = false;
    }
});

function showFormAlert(message) {
    let alertEl = document.getElementById('form-alert');
    if (!alertEl) {
        alertEl = document.createElement('div');
        alertEl.id = 'form-alert';
        alertEl.style.cssText =
            'background:#fdf0f0;border:1px solid #e8b4b4;color:#7a2020;padding:14px 18px;' +
            'border-radius:4px;font-size:.85rem;margin-bottom:20px;line-height:1.5;';
        form.insertBefore(alertEl, form.firstChild);
    }
    alertEl.textContent = message;
    alertEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => { if (alertEl.parentNode) alertEl.remove(); }, 7000);
}

/* ── Success modal ────────────────────────────────────────── */
function showSuccessModal(data) {
    const fullName  = document.getElementById('full_name').value.trim();
    const date      = dateInput.value;
    const startTime = timeSelect.value;
    const services  = getCheckedServices();
    const totalDur  = services.reduce((s, cb) => s + parseInt(cb.dataset.duration, 10), 0);
    const endTime   = data.end_time || minutesToTime(timeToMinutes(startTime) + totalDur);

    const dateFormatted = date
        ? new Date(date + 'T00:00:00').toLocaleDateString('sr-RS', { weekday:'long', day:'numeric', month:'long', year:'numeric' })
        : '';

    document.getElementById('modal-details').innerHTML = `
        <strong>Klijentkinja:</strong> ${escapeHtml(fullName)}<br>
        <strong>Datum:</strong> ${escapeHtml(dateFormatted)}<br>
        <strong>Vreme:</strong> ${escapeHtml(startTime)} – ${escapeHtml(endTime)}<br>
        <strong>Ukupno:</strong> ${data.total_price ? data.total_price + ' RSD' : ''}
    `;

    successModal.hidden = false;
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    successModal.hidden = true;
    document.body.style.overflow = '';
}

modalClose.addEventListener('click', closeModal);
successModal.addEventListener('click', (e) => {
    if (e.target === successModal) closeModal();
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !successModal.hidden) closeModal();
});

/* ── Smooth scroll for anchor links ──────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
        const target = document.querySelector(anchor.getAttribute('href'));
        if (!target) return;
        e.preventDefault();
        const offset = target.getBoundingClientRect().top + window.scrollY - (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--nav-h')) || 72);
        window.scrollTo({ top: offset, behavior: 'smooth' });
    });
});

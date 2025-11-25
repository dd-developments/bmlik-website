// --- CSS ---
import '@splidejs/splide/dist/css/splide.min.css';

// --- JS libs ---
import Splide from '@splidejs/splide';

document.addEventListener('DOMContentLoaded', () => {
    // ---------- Slider ----------
    const sliderEl = document.getElementById('zaal-slider');
    if (sliderEl) {
        new Splide(sliderEl, {
            type: 'loop',
            perPage: 1,
            autoplay: true,
            interval: 15000,   // 15s, pas aan indien gewenst
            pauseOnHover: true,
            arrows: true,
            pagination: true,
            gap: '0.75rem',
            speed: 600,
        }).mount();
    }

    // ---------- Google Calendar iFrame ----------
    const iframe = document.getElementById('gcal-iframe');
    const dateInput = document.getElementById('gcal-date');
    const modeButtons = document.querySelectorAll('button[data-mode]');
    const TZ = 'Europe/Brussels';

    // haal RUWE id op uit data-attribute en encode precies 1x
    const rawId = iframe?.dataset?.calendarId || '';
    const CAL_ID = encodeURIComponent(rawId);

    // helper YYYYMMDD
    const fmtYMD = (d) => {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const da = String(d.getDate()).padStart(2, '0');
        return `${y}${m}${da}`;
    };

    const setIframeSrc = (mode, dateStr) => {
        let url = `https://calendar.google.com/calendar/embed?src=${CAL_ID}&ctz=${encodeURIComponent(TZ)}&showTitle=0&showPrint=0&showTabs=1&showCalendars=0&mode=${mode}`;

        if (dateStr) {
            const d = new Date(`${dateStr}T00:00:00`);
            if (Number.isNaN(d.getTime())) {
                iframe.src = url; // fallback
                return;
            }

            if (mode === 'DAY' || mode === 'AGENDA') {
                const next = new Date(d.getTime() + 24 * 60 * 60 * 1000);
                url += `&dates=${fmtYMD(d)}/${fmtYMD(next)}`;
            } else if (mode === 'WEEK') {
                const day = d.getDay();                  // 0=zo ... 6=za
                const diffToMon = day === 0 ? -6 : 1 - day;
                const mon = new Date(d);
                mon.setDate(d.getDate() + diffToMon);
                const sun = new Date(mon);
                sun.setDate(mon.getDate() + 7);
                url += `&dates=${fmtYMD(mon)}/${fmtYMD(sun)}`;
            }
        }

        iframe.src = url;
    };

    // default datum = vandaag
    if (dateInput && !dateInput.value) {
        const t = new Date();
        const yyyy = t.getFullYear();
        const mm = String(t.getMonth() + 1).padStart(2, '0');
        const dd = String(t.getDate()).padStart(2, '0');
        dateInput.value = `${yyyy}-${mm}-${dd}`;
    }

    // initialiseer: week + gekozen datum
    setIframeSrc('WEEK', dateInput?.value);

    // wissel mode
    modeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const mode = btn.getAttribute('data-mode'); // DAY | WEEK | AGENDA
            setIframeSrc(mode, dateInput?.value || '');
        });
    });

    // wijzig datum
    dateInput?.addEventListener('change', () => {
        // behoud huidige mode uit de URL, anders default naar WEEK
        try {
            const u = new URL(iframe.src);
            const currentMode = u.searchParams.get('mode') || 'WEEK';
            setIframeSrc(currentMode, dateInput.value);
            const prefillLivewireDate = (ymd) => {
                // Livewire v3
                window.dispatchEvent(new CustomEvent('livewire:navigate')); // no-op safeguard
                window.Livewire?.dispatch('prefill-date', { dateYmd: ymd });
            };

            dateInput?.addEventListener('change', () => {
                // ... bestaande setIframeSrc ...
                prefillLivewireDate(dateInput.value);
            });
        } catch {
            setIframeSrc('WEEK', dateInput.value);
            const prefillLivewireDate = (ymd) => {
                // Livewire v3
                window.dispatchEvent(new CustomEvent('livewire:navigate')); // no-op safeguard
                window.Livewire?.dispatch('prefill-date', { dateYmd: ymd });
            };

            dateInput?.addEventListener('change', () => {
                // ... bestaande setIframeSrc ...
                prefillLivewireDate(dateInput.value);
            });
        }
    });

    // ---------- Booking dialog ----------
    const dlg = document.getElementById('bookingDialog');
    const openBookingBtn = document.getElementById('openBooking');
    document.querySelectorAll('[data-close-dialog]').forEach((btn) =>
        btn.addEventListener('click', () => dlg?.close())
    );
    openBookingBtn?.addEventListener('click', () => dlg?.showModal());
});

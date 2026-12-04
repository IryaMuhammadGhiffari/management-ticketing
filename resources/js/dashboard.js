const dashboard = document.querySelector('[data-dashboard]');

const applyTheme = (theme) => {
    const dark = theme === 'dark';
    document.documentElement.classList.toggle('dark', dark);
    document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#0A0A0A' : '#f6f7f8');
    const btn = document.querySelector('[data-theme-toggle]');
    if (btn) {
        btn.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        btn.innerHTML = dark
            ? '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>'
            : '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
    }
};

const storedTheme = localStorage.getItem('egzy-theme');
const preferredDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
applyTheme(storedTheme || (preferredDark ? 'dark' : 'light'));

document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
    const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
    localStorage.setItem('egzy-theme', next);
    applyTheme(next);
});

if (dashboard) {
    const dataElement = document.getElementById('ticket-data');
    const tickets = dataElement ? JSON.parse(dataElement.textContent || '[]') : [];
    const ticketsById = new Map(tickets.map((ticket) => [String(ticket.id), ticket]));

    const drawer = document.querySelector('[data-drawer]');
    const backdrop = document.querySelector('[data-drawer-backdrop]');
    const form = document.getElementById('drawer-form');
    const notes = document.getElementById('drawer-notes');
    const photo = document.getElementById('drawer-photo-image');
    const photoWrap = document.getElementById('drawer-photo-wrap');
    const repairSection = document.getElementById('drawer-repair-section');
    const repairPhoto = document.getElementById('drawer-repair-photo');
    const repairPhotoRow = document.getElementById('drawer-repair-photo-row');
    const repairPic = document.getElementById('drawer-pic-perbaikan');
    const repairPicDisplay = document.getElementById('drawer-repair-pic-display');
    const repairPicRow = document.getElementById('drawer-repair-pic-row');
    const repairFile = document.getElementById('drawer-repair-file');
    const updateUrlTemplate = dashboard.dataset.updateUrlTemplate || '';

    const text = (id, value) => {
        const element = document.getElementById(id);
        if (element) element.textContent = value || '—';
    };

    const setColor = (id, variable, value) => {
        const element = document.getElementById(id);
        if (element && value) element.style.setProperty(variable, value);
    };

    const openDrawer = (id) => {
        const ticket = ticketsById.get(String(id));
        if (!ticket || !drawer) return;

        text('drawer-number', ticket.number);
        text('drawer-issue', ticket.issue);
        text('drawer-status', ticket.status_label);
        text('drawer-type', ticket.service_label);
        text('drawer-level', ticket.priority);
        text('drawer-location', ticket.location);
        text('drawer-unit', ticket.unit);
        text('drawer-date', ticket.date_label);
        text('drawer-description', ticket.description);
        text('drawer-reporter', ticket.reporter);
        text('drawer-contact', ticket.contact);

        setColor('drawer-status', '--status-color', ticket.status_color);
        setColor('drawer-type', '--chip-color', ticket.service_color);
        setColor('drawer-level', '--level-color', ticket.priority_color);

        if (photo && photoWrap) {
            if (ticket.photo) {
                photo.src = ticket.photo;
                photo.hidden = false;
                photoWrap.hidden = false;
            } else {
                photo.removeAttribute('src');
                photo.hidden = true;
                photoWrap.hidden = true;
            }
        }

        const hasRepairPic = !!(ticket.repair_pic && String(ticket.repair_pic).trim());
        const hasRepairPhoto = !!ticket.repair_photo;
        if (repairPicDisplay) repairPicDisplay.textContent = hasRepairPic ? ticket.repair_pic : '-';
        if (repairPicRow) repairPicRow.hidden = !hasRepairPic;
        if (repairPhoto) {
            if (hasRepairPhoto) {
                repairPhoto.src = ticket.repair_photo;
                repairPhoto.hidden = false;
            } else {
                repairPhoto.removeAttribute('src');
                repairPhoto.hidden = true;
            }
        }
        if (repairPhotoRow) repairPhotoRow.hidden = !hasRepairPhoto;
        if (repairSection) repairSection.hidden = !(hasRepairPic || hasRepairPhoto);
        if (repairPic) repairPic.value = ticket.repair_pic || '';
        if (repairFile) repairFile.value = '';

        const contact = document.getElementById('drawer-contact');
        if (contact) {
            if (ticket.contact) contact.href = `tel:${ticket.contact}`;
            else contact.removeAttribute('href');
        }

        if (form) {
            form.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(ticket.id));
            const selectedStatus = form.querySelector(`input[name="dashboard_status"][value="${ticket.status}"]`);
            if (selectedStatus) selectedStatus.checked = true;
        }

        if (notes) notes.value = ticket.notes || '';

        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        backdrop?.classList.add('is-visible');
        document.body.classList.add('egzy-drawer-open');
        drawer.querySelector('[data-drawer-close]')?.focus({ preventScroll: true });
        drawer.querySelector('.egzy-drawer__scroll')?.scrollTo({ top: 0 });
    };

    const closeDrawer = () => {
        if (!drawer) return;
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        backdrop?.classList.remove('is-visible');
        document.body.classList.remove('egzy-drawer-open');
    };

    document.addEventListener('click', (event) => {
        const row = event.target.closest('[data-ticket-id]');
        if (row) { openDrawer(row.dataset.ticketId); return; }
        if (event.target.closest('[data-drawer-close]') || event.target === backdrop) closeDrawer();
        if (event.target.closest('[data-print]')) window.print();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') { closeDrawer(); return; }
        const row = event.target.closest('[data-ticket-id]');
        if (row && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            openDrawer(row.dataset.ticketId);
        }
    });

    const initialTicket = dashboard.dataset.openTicket;
    if (initialTicket) openDrawer(initialTicket);

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        window.setTimeout(() => toast.remove(), 4500);
    });
}


const hero = document.querySelector('[data-hero]');
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (hero && !reduceMotion) {
    let raf = 0;
    hero.addEventListener('pointermove', (e) => {
        if (raf) return;
        raf = window.requestAnimationFrame(() => {
            const r = hero.getBoundingClientRect();
            const x = ((e.clientX - r.left) / r.width - 0.5) * 14;
            const y = ((e.clientY - r.top) / r.height - 0.5) * 14;
            hero.style.setProperty('--hero-mx', x.toFixed(2) + 'px');
            hero.style.setProperty('--hero-my', y.toFixed(2) + 'px');
            raf = 0;
        });
    });
    hero.addEventListener('pointerleave', () => {
        hero.style.setProperty('--hero-mx', '0px');
        hero.style.setProperty('--hero-my', '0px');
    });
}

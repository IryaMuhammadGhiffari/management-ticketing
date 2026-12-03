const dashboard = document.querySelector('[data-dashboard]');

if (dashboard) {
    const dataElement = document.getElementById('ticket-data');
    const tickets = dataElement ? JSON.parse(dataElement.textContent || '[]') : [];
    const ticketsById = new Map(tickets.map((ticket) => [String(ticket.id), ticket]));

    const drawer = document.querySelector('[data-drawer]');
    const backdrop = document.querySelector('[data-drawer-backdrop]');
    const form = document.getElementById('drawer-form');
    const notes = document.getElementById('drawer-notes');
    const photo = document.getElementById('drawer-photo-image');
    const photoEmpty = document.getElementById('drawer-photo-empty');
    const updateUrlTemplate = dashboard.dataset.updateUrlTemplate || '';

    const text = (id, value) => {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value || '—';
        }
    };

    const setColor = (id, variable, value) => {
        const element = document.getElementById(id);

        if (element && value) {
            element.style.setProperty(variable, value);
        }
    };

    const openDrawer = (id) => {
        const ticket = ticketsById.get(String(id));

        if (!ticket || !drawer) {
            return;
        }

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

        if (photo) {
            if (ticket.photo) {
                photo.src = ticket.photo;
                photo.hidden = false;
                if (photoEmpty) {
                    photoEmpty.hidden = true;
                }
            } else {
                photo.removeAttribute('src');
                photo.hidden = true;
                if (photoEmpty) {
                    photoEmpty.hidden = false;
                }
            }
        }

        const contact = document.getElementById('drawer-contact');
        if (contact) {
            if (ticket.contact) {
                contact.href = `tel:${ticket.contact}`;
            } else {
                contact.removeAttribute('href');
            }
        }

        if (form) {
            form.action = updateUrlTemplate.replace('__ID__', encodeURIComponent(ticket.id));

            const selectedStatus = form.querySelector(
                `input[name="dashboard_status"][value="${ticket.status}"]`
            );
            if (selectedStatus) {
                selectedStatus.checked = true;
            }
        }

        if (notes) {
            notes.value = ticket.notes || '';
        }

        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        backdrop?.classList.add('is-visible');
        document.body.classList.add('egzy-drawer-open');
        drawer.querySelector('[data-drawer-close]')?.focus({ preventScroll: true });
        drawer.querySelector('.egzy-drawer__scroll')?.scrollTo({ top: 0 });
    };

    const closeDrawer = () => {
        if (!drawer) {
            return;
        }

        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        backdrop?.classList.remove('is-visible');
        document.body.classList.remove('egzy-drawer-open');
    };

    document.addEventListener('click', (event) => {
        const row = event.target.closest('[data-ticket-id]');
        if (row) {
            openDrawer(row.dataset.ticketId);
            return;
        }

        if (event.target.closest('[data-drawer-close]') || event.target === backdrop) {
            closeDrawer();
        }

        if (event.target.closest('[data-print]')) {
            window.print();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeDrawer();
            return;
        }

        const row = event.target.closest('[data-ticket-id]');

        if (row && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            openDrawer(row.dataset.ticketId);
        }
    });

    const initialTicket = dashboard.dataset.openTicket;
    if (initialTicket) {
        openDrawer(initialTicket);
    }

    document.querySelectorAll('[data-toast]').forEach((toast) => {
        window.setTimeout(() => toast.remove(), 4500);
    });
}

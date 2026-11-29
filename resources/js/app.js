import './call-report';
import './recordings';
import './live-overview';
import './customer-commerce';

import './customer-lines';

import './two-party-calls';

import './admin-inventory';

import './ivr-menus';

import './extension-availability';

import './follow-me';

import './media-library';

import './destination-announcement';

const portalClock = document.querySelector('[data-portal-clock]');
if (portalClock) {
    const formatter = new Intl.DateTimeFormat('fa-IR', {
        timeZone: portalClock.dataset.timezone,
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
    const updatePortalClock = () => {
        const now = new Date();
        portalClock.dateTime = now.toISOString();
        portalClock.querySelector('span').textContent = formatter.format(now);
    };
    updatePortalClock();
    window.setInterval(updatePortalClock, 1000);
}

const portalSearch = document.querySelector('[data-portal-search]');
if (portalSearch) {
    const searchInput = portalSearch.querySelector('input');
    portalSearch.querySelector('button').addEventListener('click', (event) => {
        if (!window.matchMedia('(width < 31rem)').matches || searchInput.value.trim()) return;
        event.preventDefault();
        portalSearch.setAttribute('data-search-open', '');
        searchInput.focus();
    });
    portalSearch.addEventListener('focusout', (event) => {
        if (!portalSearch.contains(event.relatedTarget)) portalSearch.removeAttribute('data-search-open');
    });
}

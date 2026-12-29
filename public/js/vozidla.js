class VehicleTable {
    constructor() {
        this.form = document.getElementById('vehicle-filters');
        if (!this.form) {
            return;
        }
        this.search = document.getElementById('vehicle-search');
        this.fuel = document.getElementById('vehicle-fuel');
        this.sort = document.getElementById('vehicle-sort');
        this.reset = document.getElementById('vehicle-reset');
        this.error = document.getElementById('vehicle-filter-error');
        this.results = document.getElementById('vehicle-results');
        this.timer = null;
        this.controller = null;
        this.registerEvents();
    }

    registerEvents() {
        this.search.addEventListener('input', () => this.scheduleUpdate(250));
        this.fuel.addEventListener('change', () => this.scheduleUpdate());
        this.sort.addEventListener('change', () => this.scheduleUpdate());
        this.form.addEventListener('submit', event => {
            event.preventDefault();
            this.scheduleUpdate();
        });
        this.reset.addEventListener('click', event => {
            event.preventDefault();
            this.resetFilters();
        });
    }

    scheduleUpdate(delay = 0) {
        clearTimeout(this.timer);
        if (this.controller) {
            this.controller.abort();
        }
        if (this.form.reportValidity()) {
            this.timer = setTimeout(() => this.update(), delay);
        }
    }

    async update() {
        const controller = new AbortController();
        this.controller = controller;
        this.error.hidden = true;
        this.results.setAttribute('aria-busy', 'true');
        const url = new URL(this.form.action);
        for (const [key, value] of new FormData(this.form)) {
            url.searchParams.set(key, value);
        }
        try {
            const response = await fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: controller.signal
            });
            if (response.redirected) {
                window.location.assign(response.url);
                return;
            }
            if (!response.ok) {
                throw new Error('Záznamy sa nepodarilo načítať.');
            }
            const html = await response.text();
            const fragment = new DOMParser().parseFromString(html, 'text/html');
            const results = fragment.getElementById('vehicle-results');
            if (!results) {
                throw new Error('Server nevrátil platné výsledky.');
            }
            if (!controller.signal.aborted) {
                this.results.replaceChildren(...results.childNodes);
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.error.textContent = 'Filtrovanie zlyhalo. Skús to znova.';
                this.error.hidden = false;
            }
        } finally {
            if (this.controller === controller) {
                this.controller = null;
                this.results.removeAttribute('aria-busy');
            }
        }
    }

    resetFilters() {
        this.search.value = '';
        this.fuel.value = '';
        this.sort.value = 'name';
        this.scheduleUpdate();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new VehicleTable();
});

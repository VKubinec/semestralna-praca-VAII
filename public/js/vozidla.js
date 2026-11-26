class VehicleTable {
    constructor() {
        this.table = document.getElementById('vehicle-table');

        if (!this.table) {
            return;
        }

        this.search = document.getElementById('vehicle-search');
        this.fuel = document.getElementById('vehicle-fuel');
        this.sort = document.getElementById('vehicle-sort');
        this.reset = document.getElementById('vehicle-reset');
        this.counter = document.getElementById('vehicle-count');
        this.noResults = document.getElementById('vehicle-no-results');

        this.tbody = this.table.querySelector('tbody');
        this.rows = Array.from(this.tbody.querySelectorAll('tr'));

        this.loadFuelOptions();
        this.registerEvents();
        this.update();
    }

    normalize(text) {
        return String(text)
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    loadFuelOptions() {
        const fuelTypes = new Set();

        this.rows.forEach(row => {
            fuelTypes.add(row.dataset.fuel);
        });

        const sortedFuels = Array.from(fuelTypes).sort();

        sortedFuels.forEach(fuel => {
            const option = document.createElement('option');
            option.value = fuel;
            option.textContent = fuel;
            this.fuel.appendChild(option);
        });
    }

    registerEvents() {
        this.search.addEventListener('input', () => this.update());
        this.fuel.addEventListener('change', () => this.update());
        this.sort.addEventListener('change', () => this.update());

        this.reset.addEventListener('click', () => {
            this.resetFilters();
        });
    }

    matches(row, searchText, selectedFuel) {
        const name = this.normalize(row.dataset.name);
        const ecv = this.normalize(row.dataset.ecv);
        const searchableText = name + ' ' + ecv;

        const words = searchText.split(/\s+/).filter(Boolean);

        const matchesText = words.every(word => {
            return searchableText.includes(word);
        });

        const matchesFuel = selectedFuel === '' ||
            row.dataset.fuel === selectedFuel;

        return matchesText && matchesFuel;
    }

    compareRows(a, b, sortType) {
        const yearA = Number(a.dataset.year);
        const yearB = Number(b.dataset.year);
        const kmA = Number(a.dataset.km);
        const kmB = Number(b.dataset.km);

        switch (sortType) {
            case 'year-desc':
                return yearB - yearA;

            case 'year-asc':
                return yearA - yearB;

            case 'km-desc':
                return kmB - kmA;

            case 'km-asc':
                return kmA - kmB;

            default:
                return a.dataset.name.localeCompare(
                    b.dataset.name,
                    'sk'
                );
        }
    }

    update() {
        const searchText = this.normalize(this.search.value);
        const selectedFuel = this.fuel.value;
        const sortType = this.sort.value;

        const visibleRows = this.rows.filter(row => {
            return this.matches(row, searchText, selectedFuel);
        });

        visibleRows.sort((a, b) => {
            return this.compareRows(a, b, sortType);
        });

        const visibleSet = new Set(visibleRows);

        this.rows.forEach(row => {
            row.style.display = visibleSet.has(row) ? '' : 'none';
        });

        visibleRows.forEach(row => {
            this.tbody.appendChild(row);
        });

        this.counter.textContent =
            `Zobrazených ${visibleRows.length} z ${this.rows.length} vozidiel`;

        this.noResults.hidden = visibleRows.length !== 0;
    }

    resetFilters() {
        this.search.value = '';
        this.fuel.value = '';
        this.sort.value = 'name';

        this.update();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new VehicleTable();
});
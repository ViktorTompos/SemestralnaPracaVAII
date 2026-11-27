class TournamentRow {
    constructor(tr) {
        this.element = tr;
        const cells = tr.cells;

        this.name = cells[0].textContent.trim();
        this.game = cells[1].textContent.trim();
        this.date = cells[2].dataset.value;
        this.location = cells[3].textContent.trim();
        this.maxTeams = Number(cells[4].dataset.value);
        this.prize = Number(cells[5].dataset.value);
    }

    matches(searchText, game) {
        const text = searchText.toLowerCase();
        //je v nazve hre albo v mieste
        const inText = this.name.toLowerCase().includes(text) ||
            this.game.toLowerCase().includes(text) ||
            this.location.toLowerCase().includes(text);
        //prazdne = vsetko
        const sameGame = game === '' || this.game === game;
        return inText && sameGame;
    }

    setVisile(visible) {
        this.element.hidden = !visible;
    }
}

class TournamentTable {
    constructor(table) {
        this.table = table;
        this.tbody = table.tBodies[0];
        //spread
        this.rows = [...this.tbody.rows].map(tr => new TournamentRow(tr));
        //sorting
        this.sortKey = null;
        this.sortAscending = true;
        this.header = this.table.querySelectorAll('th[data-sort]');

        for(const header of this.header) {
            header.dataset.label = header.textContent.trim();
            header.addEventListener('click', () => this.sortBy(header.dataset.sort));
        }

        this.searchInput = document.getElementById('tournament-search');
        this.gameSelect = document.getElementById('tournament-game-filter');
        this.summary = document.getElementById('tournament-summary');
        this.fillGameSelect();

        //zmenis filter prepocitaj oc zobrazit
        //toto bolo na prednaske '() =>' by si mal zachovat this atributy
        this.searchInput.addEventListener('input', () => this.applyFilters());
        this.gameSelect.addEventListener('change', () => this.applyFilters());
        this.applyFilters();
    }

    applyFilters() {
        const text = this.searchInput.value.trim();
        const game = this.gameSelect.value;
        let visibleCount = 0;
        let prizeSum = 0;

        for(const row of this.rows) {
            const ok = row.matches(text, game);
            row.setVisile(ok);
            if (ok === true) {
                visibleCount++;
                prizeSum += row.prize;
            }
        }
        this.summary.textContent = `Zobrazených: ${visibleCount} z ${this.rows.length}. Súčet odmien zobrazených turnajov: ${prizeSum.toLocaleString('sk-SK')}`;
    }

    fillGameSelect() {
        //ukladame hry len raz pomocou Set
        const games = new Set(this.rows.map(row => row.game));

        for (const game of games) {
            const option = document.createElement('option');
            option.value = game;
            option.textContent = game;
            this.gameSelect.appendChild(option);
        }
    }

    sortBy(key) {
        if (this.sortKey === key) {
            //otoc
            this.sortAscending = !this.sortAscending;
        } else {
            this.sortKey = key;
            this.sortAscending = true;
        }
        this.rows.sort((a, b) => {
            const first = a[key];
            const second = b[key];

            let result;
            if(typeof first === 'number') {
                result = first - second;
            } else {
                result = first.localeCompare(second);
            }
            return this.sortAscending ? result : -result;
        });

        this.renderRows();
        this.updateHeaderArrows();
    }

    renderRows() {
        for (const row of this.rows) {
            this.tbody.appendChild(row.element);
        }
    }

    updateHeaderArrows() {
        for (const header of this.header) {
            let arrow = '';
            if (header.dataset.sort === this.sortKey) {
                arrow = this.sortAscending ? ' ▲' : ' ▼';
            }

            header.textContent = header.dataset.label + arrow;
        }
    }
}

const tournamentsTable = document.getElementById('tournaments-table');
if (tournamentsTable) {
    new TournamentTable(tournamentsTable);
}
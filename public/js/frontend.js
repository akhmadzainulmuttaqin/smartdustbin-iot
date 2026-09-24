document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-filter-table]').forEach(input => {
        const table = document.getElementById(input.dataset.filterTable);
        if (!table) return;
        const rows = [...table.querySelectorAll('[data-search-row]')];
        const empty = table.querySelector('[data-filter-empty]');
        input.addEventListener('input', () => {
            const query = input.value.trim().toLocaleLowerCase();
            let matches = 0;
            rows.forEach(row => {
                const match = row.cells[0].textContent.toLocaleLowerCase().includes(query);
                row.hidden = !match;
                if (match) matches += 1;
            });
            if (empty) empty.hidden = !rows.length || matches > 0;
        });
    });
});

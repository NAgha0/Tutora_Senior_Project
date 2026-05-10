export function initTodoFilters() {
    const list = document.getElementById('tu-todo-list');
    const filterRoot = document.getElementById('tu-todo-filters');

    if (!list || !filterRoot) return;

    const rows = list.querySelectorAll('.tu-todo-row[data-todo-lane]');

    filterRoot.querySelectorAll('[data-todo-filter]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const value = btn.getAttribute('data-todo-filter');

            filterRoot.querySelectorAll('[data-todo-filter]').forEach(function (b) {
                b.classList.toggle('is-on', b === btn);
            });

            rows.forEach(function (row) {
                const lane = row.getAttribute('data-todo-lane');
                row.classList.toggle('is-hidden', value !== 'all' && lane !== value);
            });
        });
    });
}
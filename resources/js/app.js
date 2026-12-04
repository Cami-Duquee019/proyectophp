import './bootstrap';

const calendar = document.querySelector('[data-calendar]');

if (calendar) {
    const monthLabel = calendar.querySelector('[data-calendar-label]');
    const grid = calendar.querySelector('[data-calendar-grid]');
    const current = new Date();
    const state = { date: new Date(current), view: 'month', events: [] };
    const names = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];

    async function loadEvents() {
        const from = new Date(state.date);
        const to = new Date(state.date);
        if (state.view === 'month') {
            from.setDate(1);
            from.setDate(from.getDate() - from.getDay());
            to.setMonth(to.getMonth() + 1, 0);
            to.setDate(to.getDate() + (6 - to.getDay()));
        } else if (state.view === 'week') {
            from.setDate(from.getDate() - from.getDay());
            to.setDate(from.getDate() + 6);
        } else {
            to.setDate(from.getDate() + 1);
        }
        const params = new URLSearchParams({ start: from.toISOString(), end: to.toISOString() });
        const response = await fetch(`${calendar.dataset.eventsUrl}?${params}`, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        });
        if (!response.ok) throw new Error('No fue posible cargar el calendario.');
        state.events = await response.json();
        render();
    }

    function render() {
        const label = new Intl.DateTimeFormat('es-CO', { month: 'long', year: 'numeric' });
        monthLabel.textContent = state.view === 'day'
            ? new Intl.DateTimeFormat('es-CO', { dateStyle: 'full' }).format(state.date)
            : label.format(state.date);
        grid.replaceChildren();

        if (state.view === 'month') {
            names.forEach((name) => {
                const heading = document.createElement('div');
                heading.className = 'p-2 text-center text-xs font-extrabold uppercase tracking-wider text-rose-600';
                heading.textContent = name;
                grid.append(heading);
            });
            const first = new Date(state.date.getFullYear(), state.date.getMonth(), 1);
            first.setDate(first.getDate() - first.getDay());
            for (let day = 0; day < 42; day += 1) {
                const date = new Date(first);
                date.setDate(first.getDate() + day);
                addCell(date, date.getMonth() === state.date.getMonth());
            }
        } else {
            const start = new Date(state.date);
            if (state.view === 'week') start.setDate(start.getDate() - start.getDay());
            const count = state.view === 'week' ? 7 : 1;
            grid.classList.toggle('grid-cols-1', count === 1);
            grid.classList.toggle('grid-cols-7', count === 7);
            for (let index = 0; index < count; index += 1) {
                const date = new Date(start);
                date.setDate(start.getDate() + index);
                addCell(date, true);
            }
        }
    }

    function addCell(date, currentMonth) {
        const cell = document.createElement('div');
        cell.className = `calendar-cell ${currentMonth ? '' : 'bg-stone-50 text-stone-400'}`;
        const day = document.createElement('div');
        day.className = 'font-bold';
        day.textContent = new Intl.DateTimeFormat('es-CO', { weekday: 'short', day: 'numeric' }).format(date);
        cell.append(day);
        state.events
            .filter((event) => new Date(event.start).toDateString() === date.toDateString())
            .forEach((event) => {
                const link = document.createElement('a');
                link.className = 'calendar-event';
                link.href = event.url;
                link.textContent = `${new Intl.DateTimeFormat('es-CO', { hour: '2-digit', minute: '2-digit' }).format(new Date(event.start))} ${event.title}`;
                cell.append(link);
            });
        grid.append(cell);
    }

    calendar.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-calendar-action]');
        if (!button) return;
        const action = button.dataset.calendarAction;
        if (action === 'today') state.date = new Date(current);
        else if (action === 'view') state.view = button.dataset.calendarView;
        else {
            const amount = action === 'next' ? 1 : -1;
            if (state.view === 'month') {
                state.date.setDate(1);
                state.date.setMonth(state.date.getMonth() + amount);
            }
            else state.date.setDate(state.date.getDate() + amount * (state.view === 'week' ? 7 : 1));
        }
        try {
            await loadEvents();
        } catch (error) {
            calendar.querySelector('[data-calendar-error]').textContent = error.message;
        }
    });

    loadEvents().catch((error) => {
        calendar.querySelector('[data-calendar-error]').textContent = error.message;
    });
}

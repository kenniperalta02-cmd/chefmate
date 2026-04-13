/**
 * ChefMate – Grocery List JS
 */

const GroceryListPage = (() => {
    const API = APP_URL + '/api/grocery-list/index.php';

    let currentWeek = getMonday(new Date());
    let groceryList = null;
    let items       = [];

    function getMonday(d) {
        const date = new Date(d);
        const day  = date.getDay();
        const diff = date.getDate() - day + (day === 0 ? -6 : 1);
        date.setDate(diff);
        date.setHours(0,0,0,0);
        return date;
    }

    function formatDate(d) { return d.toISOString().split('T')[0]; }

    function weekLabel(d) {
        return d.toLocaleDateString('en-US', { month:'long', day:'numeric', year:'numeric' });
    }

    async function loadList() {
        document.getElementById('weekLabel').textContent = 'Week of ' + weekLabel(currentWeek);
        showSkeleton();

        const res = await apiFetch(`${API}?week=${formatDate(currentWeek)}`);
        hideSkeleton();

        if (!res?.ok || !res.data.data) {
            groceryList = null;
            items = [];
            renderEmpty();
            return;
        }

        groceryList = res.data.data;
        items = groceryList.items || [];
        renderList();
    }

    function renderEmpty() {
        document.getElementById('groceryContent').innerHTML = `
            <div class="empty-state border-2 border-dashed rounded-3 py-5">
                <i class="bi bi-cart3"></i>
                <h5>No grocery list for this week</h5>
                <p class="text-muted">Create a meal plan and generate your grocery list.</p>
                <a href="${APP_URL}/meal-planner.php" class="btn btn-chef">
                    <i class="bi bi-calendar3 me-2"></i>Go to Meal Planner
                </a>
            </div>`;
    }

    function renderList() {
        const checked = items.filter(i => i.checked).length;
        const total   = items.length;
        const pct     = total ? Math.round((checked / total) * 100) : 0;

        // Progress
        const progressEl = document.getElementById('progressWrap');
        if (progressEl) {
            progressEl.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">${checked} of ${total} items checked</small>
                    <small class="text-muted">${pct}%</small>
                </div>
                <div class="progress" style="height:6px">
                    <div class="progress-bar progress-bar-chef" style="width:${pct}%"></div>
                </div>`;
        }

        // Group by recipe
        const groups = {};
        items.forEach((item, idx) => {
            const key = item.recipeTitle || 'Other';
            if (!groups[key]) groups[key] = [];
            groups[key].push({ ...item, _idx: idx });
        });

        let html = '';
        Object.entries(groups).forEach(([recipe, groupItems]) => {
            html += `<div class="mb-4">
                <h3 class="grocery-category">${escHtml(recipe)}</h3>
                <div class="d-flex flex-column gap-2">`;
            groupItems.forEach(item => {
                const cls  = item.checked ? 'checked' : '';
                const icon = item.checked ? 'bi-check-circle-fill' : 'bi-circle';
                html += `
                    <div class="grocery-item ${cls}" data-idx="${item._idx}" onclick="GroceryListPage.toggle(${item._idx})">
                        <span class="grocery-check"><i class="bi ${icon}"></i></span>
                        <span class="grocery-name">${escHtml(item.name)}</span>
                        <span class="grocery-amount shadow-sm">${item.amount} ${escHtml(item.unit)}</span>
                    </div>`;
            });
            html += `</div></div>`;
        });

        document.getElementById('groceryContent').innerHTML = html;
    }

    function toggle(idx) {
        const previouslyChecked = items.filter(i => i.checked).length;
        items[idx].checked = !items[idx].checked;
        const nowChecked = items.filter(i => i.checked).length;

        // Confetti explosion if the list was just fully completed
        if (nowChecked === items.length && items.length > 0 && previouslyChecked !== items.length) {
            triggerConfetti();
        }

        renderList();
    }

    function triggerConfetti() {
        if (typeof confetti !== 'undefined') {
            confetti({
                particleCount: 150,
                spread: 70,
                origin: { y: 0.6 },
                colors: ['#F97316', '#10B981', '#3B82F6']
            });
        }
    }

    function showSkeleton() {
        document.getElementById('groceryContent').innerHTML = Array.from({ length: 3 }, () => `
            <div class="mb-4">
                <div class="skeleton mb-3" style="height:28px; width:40%;"></div>
                <div class="d-flex flex-column gap-2">
                    ${Array.from({ length: 3 }, () => `
                        <div class="grocery-item border" style="background:var(--bs-card-bg, #fff)">
                            <div class="skeleton rounded-circle" style="width:24px;height:24px;flex-shrink:0"></div>
                            <div class="skeleton flex-grow-1" style="height:16px"></div>
                            <div class="skeleton shadow-sm" style="width:60px;height:24px;border-radius:12px"></div>
                        </div>`).join('')}
                </div>
            </div>`).join('');
    }
    function hideSkeleton() {
        const el = document.getElementById('groceryContent');
        if (el && el.querySelector('.skeleton')) el.innerHTML = '';
    }

    function init() {
        if (!Auth.isLoggedIn()) {
            window.location.href = APP_URL + '/login.php';
            return;
        }

        loadList();

        document.getElementById('prevWeek')?.addEventListener('click', () => {
            currentWeek = new Date(currentWeek);
            currentWeek.setDate(currentWeek.getDate() - 7);
            loadList();
        });
        document.getElementById('nextWeek')?.addEventListener('click', () => {
            currentWeek = new Date(currentWeek);
            currentWeek.setDate(currentWeek.getDate() + 7);
            loadList();
        });
        document.getElementById('refreshBtn')?.addEventListener('click', loadList);
        document.getElementById('refreshFab')?.addEventListener('click', loadList);
    }

    return { init, toggle };
})();

document.addEventListener('DOMContentLoaded', GroceryListPage.init);

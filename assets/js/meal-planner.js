/**
 * ChefMate – Meal Planner JS
 */

const MealPlanner = (() => {
    const API = APP_URL + '/api/meal-plans/index.php';
    const DAYS = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
    const MEALS = ['BREAKFAST','LUNCH','DINNER'];

    let currentWeekStart = getMonday(new Date());
    let currentPlan      = null;
    let allPlans         = [];

    function getMonday(d) {
        const date = new Date(d);
        const day  = date.getDay();
        const diff = date.getDate() - day + (day === 0 ? -6 : 1);
        date.setDate(diff);
        date.setHours(0,0,0,0);
        return date;
    }

    function formatDate(d) {
        return d.toISOString().split('T')[0];
    }

    function weekLabel(start) {
        const end = new Date(start);
        end.setDate(end.getDate() + 6);
        const fmt = (d) => d.toLocaleDateString('en-US', { month:'short', day:'numeric' });
        return `${fmt(start)} – ${fmt(end)}, ${start.getFullYear()}`;
    }

    // ── Load plans ────────────────────────────────────────────────────────────
    async function loadPlans() {
        const wrap = document.getElementById('plannerWrap');

        const res = await apiFetch(API);

        if (!res) {
            // apiFetch returned undefined — 401, already redirecting to login
            return;
        }

        if (!res.ok) {
            if (wrap) wrap.innerHTML = `<div class="empty-state"><i class="bi bi-exclamation-circle"></i><h5>Failed to load meal plans</h5><p class="text-muted">${res.data?.message || 'Please try again.'}</p></div>`;
            return;
        }

        allPlans = res.data.data || [];
        findCurrentPlan();
        renderPlanner();

        // Handle ?add= param after plans are loaded
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('add')) {
            if (!currentPlan) {
                showToast('Create a meal plan first', 'info');
            } else {
                openAddModal(0, 'DINNER');
                const title = urlParams.get('title') || '';
                document.getElementById('recipeSearchInput').value = title;
                if (title) searchForModal(title);
            }
        }
    }

    function findCurrentPlan() {
        const ws = formatDate(currentWeekStart);
        currentPlan = allPlans.find(p => p.week_start === ws) || null;
    }

    // ── Render ────────────────────────────────────────────────────────────────
    function renderPlanner() {
        document.getElementById('weekLabel').textContent = weekLabel(currentWeekStart);

        const wrap = document.getElementById('plannerWrap');
        if (!wrap) return;

        if (!currentPlan) {
            wrap.innerHTML = `
                <div class="empty-state border-2 border-dashed rounded-3 py-5">
                    <i class="bi bi-calendar3"></i>
                    <h5>No meal plan for this week</h5>
                    <p class="text-muted">Create one to start planning your meals.</p>
                    <button class="btn btn-chef" id="createPlanBtn">
                        <i class="bi bi-plus-lg me-2"></i>Create Meal Plan
                    </button>
                </div>`;
            document.getElementById('createPlanBtn')?.addEventListener('click', createPlan);
            document.getElementById('generateGroceryBtn')?.classList.add('d-none');
            return;
        }

        document.getElementById('generateGroceryBtn')?.classList.remove('d-none');

        // Build grid
        let html = `<div class="overflow-auto"><div class="planner-grid">`;

        // Header row: empty corner + day headers
        html += `<div></div>`;
        const weekDays = Array.from({ length: 7 }, (_, i) => {
            const d = new Date(currentWeekStart);
            d.setDate(d.getDate() + i);
            return d;
        });
        weekDays.forEach((d, i) => {
            html += `<div class="planner-day-header">
                <div>${DAYS[i]}</div>
                <div class="fw-normal text-muted" style="font-size:.7rem">${d.getDate()}/${d.getMonth()+1}</div>
            </div>`;
        });

        // Meal rows
        MEALS.forEach(meal => {
            html += `<div class="planner-meal-label">${meal.charAt(0) + meal.slice(1).toLowerCase()}</div>`;
            for (let day = 0; day < 7; day++) {
                const items = (currentPlan.items || []).filter(
                    i => i.day_of_week == day && i.meal_type === meal
                );
                html += `<div class="planner-cell" data-day="${day}" data-meal="${meal}">`;
                items.forEach(item => {
                    html += `<div class="planner-item">
                        ${escHtml(item.title)}
                        <button class="remove-item" data-item-id="${item.id}" title="Remove">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>`;
                });
                html += `<button class="add-to-plan-btn" data-day="${day}" data-meal="${meal}">
                    <i class="bi bi-plus"></i> Add
                </button>`;
                html += `</div>`;
            }
        });

        html += `</div></div>`;
        wrap.innerHTML = html;

        // Bind remove buttons
        wrap.querySelectorAll('.remove-item').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                removeItem(parseInt(btn.dataset.itemId));
            });
        });

        // Bind add buttons
        wrap.querySelectorAll('.add-to-plan-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                openAddModal(parseInt(btn.dataset.day), btn.dataset.meal);
            });
        });
    }

    // ── Create plan ───────────────────────────────────────────────────────────
    async function createPlan() {
        const res = await apiFetch(API, {
            method: 'POST',
            body: JSON.stringify({ week_start: formatDate(currentWeekStart) }),
        });
        if (res?.ok) {
            currentPlan = res.data.data;
            allPlans.push(currentPlan);
            renderPlanner();
            showToast('Meal plan created!', 'success');
        } else {
            showToast('Failed to create meal plan', 'error');
        }
    }

    // ── Remove item ───────────────────────────────────────────────────────────
    async function removeItem(itemId) {
        const res = await apiFetch(`${API}?item_id=${itemId}`, { method: 'DELETE' });
        if (res?.ok) {
            currentPlan.items = currentPlan.items.filter(i => i.id != itemId);
            renderPlanner();
        } else {
            showToast('Failed to remove item', 'error');
        }
    }

    // ── Add item modal ────────────────────────────────────────────────────────
    function openAddModal(day, meal) {
        document.getElementById('modalDay').value  = day;
        document.getElementById('modalMeal').value = meal;
        document.getElementById('modalDayLabel').textContent  = DAYS[day];
        document.getElementById('modalMealLabel').textContent = meal.charAt(0) + meal.slice(1).toLowerCase();
        document.getElementById('recipeSearchInput').value = '';
        document.getElementById('recipeSearchResults').innerHTML = '';
        const modal = new bootstrap.Modal(document.getElementById('addRecipeModal'));
        modal.show();
    }

    async function searchForModal(query) {
        if (query.length < 2) return;
        const res = await apiFetch(`${APP_URL}/api/recipes/search.php?query=${encodeURIComponent(query)}&number=8`);
        if (!res?.ok) return;
        const results = res.data.results || [];
        const el = document.getElementById('recipeSearchResults');
        el.innerHTML = results.map(r => `
            <button class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-2"
                    data-id="${r.id}" data-title="${escHtml(r.title)}" data-image="${escHtml(r.image||'')}">
                <img src="${r.image||''}" width="40" height="40" style="object-fit:cover;border-radius:.35rem"
                     onerror="this.style.display='none'">
                <span class="small">${escHtml(r.title)}</span>
            </button>`).join('');

        el.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => addItemFromModal(btn));
        });
    }

    async function addItemFromModal(btn) {
        const day  = parseInt(document.getElementById('modalDay').value);
        const meal = document.getElementById('modalMeal').value;

        const res = await apiFetch(API, {
            method: 'PUT',
            body: JSON.stringify({
                meal_plan_id: currentPlan.id,
                recipe_id:    parseInt(btn.dataset.id),
                title:        btn.dataset.title,
                image:        btn.dataset.image,
                day_of_week:  day,
                meal_type:    meal,
                servings:     1,
            }),
        });

        if (res?.ok) {
            currentPlan.items = currentPlan.items || [];
            currentPlan.items.push(res.data.data);
            bootstrap.Modal.getInstance(document.getElementById('addRecipeModal'))?.hide();
            renderPlanner();
            showToast('Recipe added to plan!', 'success');
        } else {
            showToast('Failed to add recipe', 'error');
        }
    }

    // ── Generate grocery list ─────────────────────────────────────────────────
    async function generateGrocery() {
        if (!currentPlan) return;
        const res = await apiFetch(APP_URL + '/api/grocery-list/index.php', {
            method: 'POST',
            body: JSON.stringify({ meal_plan_id: currentPlan.id }),
        });
        if (res?.ok) {
            showToast('Grocery list generated!', 'success');
            setTimeout(() => window.location.href = APP_URL + '/grocery-list.php', 800);
        } else {
            showToast(res?.data?.message || 'Failed to generate grocery list', 'error');
        }
    }

    // ── Init ──────────────────────────────────────────────────────────────────
    function init() {
        if (!Auth.isLoggedIn()) {
            window.location.href = APP_URL + '/login.php';
            return;
        }

        loadPlans();

        document.getElementById('prevWeek')?.addEventListener('click', () => {
            currentWeekStart.setDate(currentWeekStart.getDate() - 7);
            findCurrentPlan();
            renderPlanner();
        });
        document.getElementById('nextWeek')?.addEventListener('click', () => {
            currentWeekStart.setDate(currentWeekStart.getDate() + 7);
            findCurrentPlan();
            renderPlanner();
        });
        document.getElementById('generateGroceryBtn')?.addEventListener('click', generateGrocery);

        // Modal search
        let searchTimer;
        document.getElementById('recipeSearchInput')?.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => searchForModal(this.value.trim()), 350);
        });
    }

    return { init };
})();

document.addEventListener('DOMContentLoaded', MealPlanner.init);

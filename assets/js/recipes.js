/**
 * ChefMate – Recipes Explorer JS
 */

const RecipesPage = (() => {
    const API = APP_URL + '/api/recipes/index.php';
    const SEARCH_API = APP_URL + '/api/recipes/search.php';

    let currentFilters = { offset: 0, number: 12 };
    let totalResults   = 0;

    // ── Render recipe grid ────────────────────────────────────────────────────
    function renderRecipes(recipes, append = false) {
        const grid = document.getElementById('recipeGrid');
        if (!grid) return;

        if (!append) grid.innerHTML = '';

        if (!recipes || recipes.length === 0) {
            if (!append) grid.innerHTML = `
                <div class="col-12">
                    <div class="empty-state">
                        <i class="bi bi-search"></i>
                        <h5>No recipes found</h5>
                        <p>Try different search terms or filters.</p>
                    </div>
                </div>`;
            return;
        }

        const favIds = getFavIds();

        recipes.forEach((r, i) => {
            const isFav = favIds.includes(r.id);
            const card  = buildRecipeCard(r, isFav, i);
            grid.insertAdjacentHTML('beforeend', card);
        });

        // Attach fav button listeners
        grid.querySelectorAll('.fav-btn:not([data-bound])').forEach(btn => {
            btn.setAttribute('data-bound', '1');
            btn.addEventListener('click', handleFavToggle);
        });
    }

    function buildRecipeCard(r, isFav, index) {
        const img   = r.image || APP_URL + '/assets/images/no-image.png';
        const time  = r.readyInMinutes ? `<span class="me-2"><i class="bi bi-clock me-1"></i>${r.readyInMinutes}m</span>` : '';
        const srv   = r.servings       ? `<span><i class="bi bi-people me-1"></i>${r.servings}</span>` : '';
        const diet  = r.diets?.[0]     ? `<span class="diet-badge">${r.diets[0]}</span>` : '';
        const favCls = isFav ? 'active' : '';
        const favIcon = isFav ? 'bi-heart-fill' : 'bi-heart';
        const loggedIn = !!Auth.getToken();

        return `
        <div class="col-6 col-md-4 col-lg-3 stagger-item" style="animation-delay:${index * 0.05}s">
            <div class="card recipe-card h-100" onclick="window.location='${APP_URL}/recipe-details.php?id=${r.id}'">
                <div class="recipe-card-img-wrap">
                    <img src="${img}" alt="${escHtml(r.title)}" class="recipe-card-img"
                         onerror="this.src='${APP_URL}/assets/images/no-image.png'">
                    ${diet}
                    ${loggedIn ? `
                    <button class="fav-btn ${favCls}" data-id="${r.id}"
                            data-title="${escHtml(r.title)}"
                            data-image="${escHtml(r.image || '')}"
                            data-ready="${r.readyInMinutes || ''}"
                            data-servings="${r.servings || ''}">
                        <i class="bi ${favIcon}"></i>
                    </button>` : ''}
                </div>
                <div class="card-body p-3">
                    <p class="recipe-card-title mb-2">${escHtml(r.title)}</p>
                    <div class="text-muted small d-flex flex-wrap">${time}${srv}</div>
                </div>
            </div>
        </div>`;
    }

    // ── Favorites ─────────────────────────────────────────────────────────────
    function getFavIds() {
        try { return JSON.parse(localStorage.getItem('chefmate_fav_ids') || '[]'); }
        catch { return []; }
    }
    function setFavIds(ids) { localStorage.setItem('chefmate_fav_ids', JSON.stringify(ids)); }

    async function handleFavToggle(e) {
        e.stopPropagation();
        if (!Auth.isLoggedIn()) {
            showToast('Please login to save favorites', 'info');
            return;
        }
        const btn      = e.currentTarget;
        const recipeId = parseInt(btn.dataset.id);
        const ids      = getFavIds();
        const isFav    = ids.includes(recipeId);

        if (isFav) {
            const res = await apiFetch(
                `${APP_URL}/api/favorites/index.php?recipe_id=${recipeId}`,
                { method: 'DELETE' }
            );
            if (res?.ok) {
                setFavIds(ids.filter(id => id !== recipeId));
                btn.classList.remove('active');
                btn.querySelector('i').className = 'bi bi-heart';
                showToast('Removed from favorites', 'info');
            }
        } else {
            const res = await apiFetch(`${APP_URL}/api/favorites/index.php`, {
                method: 'POST',
                body: JSON.stringify({
                    recipe_id:        recipeId,
                    title:            btn.dataset.title,
                    image:            btn.dataset.image,
                    ready_in_minutes: parseInt(btn.dataset.ready) || null,
                    servings:         parseInt(btn.dataset.servings) || null,
                }),
            });
            if (res?.ok) {
                setFavIds([...ids, recipeId]);
                btn.classList.add('active');
                btn.querySelector('i').className = 'bi bi-heart-fill';
                showToast('Added to favorites ❤️', 'success');
            }
        }
    }

    // ── Load recipes ──────────────────────────────────────────────────────────
    async function loadRecipes(append = false) {
        showSkeleton();
        const params = new URLSearchParams(
            Object.fromEntries(Object.entries(currentFilters).filter(([,v]) => v !== null && v !== ''))
        );
        const url = currentFilters.query
            ? `${SEARCH_API}?${params}`
            : `${API}?${params}`;

        let res;
        try {
            res = await apiFetch(url);
        } catch (err) {
            hideSkeleton();
            showToast('Failed to load recipes', 'error');
            return;
        }

        hideSkeleton();

        if (!res?.ok) { showToast('Failed to load recipes', 'error'); return; }

        const results = res.data.results || [];
        // For random recipes the API returns count(results) as totalResults which
        // prevents pagination. Use a large sentinel so Next always appears when
        // a full page was returned.
        const reported = res.data.totalResults ?? results.length;
        totalResults = reported > results.length
            ? reported
            : (results.length === currentFilters.number ? currentFilters.offset + results.length + 1 : currentFilters.offset + results.length);

        renderRecipes(results, append);
        updatePagination();
        updateActiveFilters();
    }

    // ── Skeleton ──────────────────────────────────────────────────────────────
    function showSkeleton() {
        const grid = document.getElementById('recipeGrid');
        if (!grid) return;
        grid.innerHTML = Array.from({ length: 12 }, () => `
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card">
                    <div class="skeleton" style="height:200px"></div>
                    <div class="card-body p-3">
                        <div class="skeleton mb-2" style="height:14px;width:90%"></div>
                        <div class="skeleton" style="height:12px;width:60%"></div>
                    </div>
                </div>
            </div>`).join('');
    }
    function hideSkeleton() {
        // Skeleton is replaced by renderRecipes; on error we clear it manually
        const grid = document.getElementById('recipeGrid');
        if (grid && grid.querySelector('.skeleton')) grid.innerHTML = '';
    }

    // ── Pagination ────────────────────────────────────────────────────────────
    function updatePagination() {
        const wrap = document.getElementById('paginationWrap');
        if (!wrap) return;
        const offset = currentFilters.offset || 0;
        const number = currentFilters.number || 12;
        const hasPrev = offset > 0;
        const hasNext = (offset + number) < totalResults;

        wrap.innerHTML = `
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item ${hasPrev ? '' : 'disabled'}">
                        <button class="page-link" id="prevPage">
                            <i class="bi bi-chevron-left"></i> Previous
                        </button>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link text-muted small">
                            ${offset + 1}–${Math.min(offset + number, totalResults)} of ${totalResults}
                        </span>
                    </li>
                    <li class="page-item ${hasNext ? '' : 'disabled'}">
                        <button class="page-link" id="nextPage">
                            Next <i class="bi bi-chevron-right"></i>
                        </button>
                    </li>
                </ul>
            </nav>`;

        document.getElementById('prevPage')?.addEventListener('click', () => {
            if (!hasPrev) return;
            currentFilters.offset = Math.max(0, offset - number);
            loadRecipes();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        document.getElementById('nextPage')?.addEventListener('click', () => {
            if (!hasNext) return;
            currentFilters.offset = offset + number;
            loadRecipes();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // ── Active filter chips ───────────────────────────────────────────────────
    function updateActiveFilters() {
        const wrap = document.getElementById('activeFilters');
        if (!wrap) return;
        const skip = ['offset', 'number'];
        const chips = Object.entries(currentFilters)
            .filter(([k, v]) => !skip.includes(k) && v)
            .map(([k, v]) => `
                <span class="filter-chip">
                    <span class="text-capitalize">${k.replace(/([A-Z])/g,' $1')}: ${v}</span>
                    <button class="remove-chip" data-key="${k}">
                        <i class="bi bi-x"></i>
                    </button>
                </span>`).join('');

        wrap.innerHTML = chips;
        if (chips) {
            wrap.insertAdjacentHTML('beforeend', `
                <button class="btn btn-link btn-sm text-muted p-0 ms-1" id="clearAllFilters">
                    Clear all
                </button>`);
        }

        wrap.querySelectorAll('.remove-chip').forEach(btn => {
            btn.addEventListener('click', () => {
                delete currentFilters[btn.dataset.key];
                currentFilters.offset = 0;
                loadRecipes();
            });
        });
        document.getElementById('clearAllFilters')?.addEventListener('click', () => {
            currentFilters = { offset: 0, number: 12 };
            document.getElementById('searchInput').value = '';
            // Reset all filter dropdowns visually
            ['cuisine', 'diet', 'type', 'maxReadyTime'].forEach(key => {
                const el = document.getElementById(`filter_${key}`);
                if (el) el.value = '';
            });
            loadRecipes();
        });
    }

    // ── Init ──────────────────────────────────────────────────────────────────
    function init() {
        // Pre-load favorites from server before first render to avoid stale heart icons
        const favPromise = Auth.isLoggedIn()
            ? apiFetch(APP_URL + '/api/favorites/index.php').then(res => {
                if (res?.ok) {
                    const ids = (res.data.data || []).map(f => parseInt(f.recipe_id));
                    setFavIds(ids);
                }
              }).catch(() => {})
            : Promise.resolve();

        favPromise.then(() => loadRecipes());

        // Search form
        document.getElementById('searchForm')?.addEventListener('submit', e => {
            e.preventDefault();
            currentFilters.query  = document.getElementById('searchInput').value.trim();
            currentFilters.offset = 0;
            loadRecipes();
        });

        // Filter selects
        ['cuisine', 'diet', 'type', 'maxReadyTime'].forEach(key => {
            document.getElementById(`filter_${key}`)?.addEventListener('change', function () {
                if (this.value) currentFilters[key] = this.value;
                else delete currentFilters[key];
                currentFilters.offset = 0;
                loadRecipes();
            });
        });

        // Advanced filter toggle
        document.getElementById('toggleFilters')?.addEventListener('click', () => {
            const panel = document.getElementById('advancedFilters');
            panel?.classList.toggle('d-none');
        });
    }

    return { init };
})();

document.addEventListener('DOMContentLoaded', RecipesPage.init);

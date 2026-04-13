/**
 * ChefMate – Recipe Details JS
 */

document.addEventListener('DOMContentLoaded', async () => {
    const params   = new URLSearchParams(window.location.search);
    const recipeId = parseInt(params.get('id'));
    if (!recipeId) { window.location.href = APP_URL + '/recipes.php'; return; }

    showDetailSkeleton();

    const res = await apiFetch(`${APP_URL}/api/recipes/detail.php?id=${recipeId}`);
    if (!res?.ok) {
        document.getElementById('detailContent').innerHTML = `
            <div class="empty-state"><i class="bi bi-exclamation-circle"></i>
            <h5>Recipe not found</h5>
            <a href="${APP_URL}/recipes.php" class="btn btn-chef mt-3">Browse Recipes</a></div>`;
        return;
    }

    const r = res.data?.data;
    if (!r || !r.id) {
        document.getElementById('detailContent').innerHTML = `
            <div class="empty-state"><i class="bi bi-exclamation-circle"></i>
            <h5>Recipe not found</h5>
            <a href="${APP_URL}/recipes.php" class="btn btn-chef mt-3">Browse Recipes</a></div>`;
        document.getElementById('detailSkeleton')?.classList.add('d-none');
        document.getElementById('detailContent')?.classList.remove('d-none');
        return;
    }
    try {
        renderDetail(r);
    } catch(err) {
        console.error('renderDetail error:', err);
        document.getElementById('detailSkeleton')?.classList.add('d-none');
        document.getElementById('detailContent').innerHTML = `
            <div class="empty-state"><i class="bi bi-exclamation-circle"></i>
            <h5>Failed to render recipe</h5>
            <p class="text-muted small">${err.message}</p>
            <a href="${APP_URL}/recipes.php" class="btn btn-chef mt-3">Browse Recipes</a></div>`;
        document.getElementById('detailContent')?.classList.remove('d-none');
        return;
    }
    checkFavState(recipeId);
});

function renderDetail(r) {
    document.title = r.title + ' – ChefMate';

    // Hero image
    const heroImg = document.getElementById('heroImg');
    if (heroImg) {
        if (r.image) {
            heroImg.src = r.image;
            heroImg.alt = r.title;
            heroImg.onerror = () => {
                heroImg.style.display = 'none';
                heroImg.parentElement?.classList.add('img-failed');
            };
        } else {
            heroImg.style.display = 'none';
            heroImg.parentElement?.classList.add('img-failed');
        }
    }

    // Title & badges
    setHtml('recipeTitle', escHtml(r.title));

    const badgesEl = document.getElementById('recipeBadges');
    if (badgesEl) {
        const badges = [
            ...(r.cuisines || []).map(c => `<span class="badge bg-secondary me-1">${c}</span>`),
            ...(r.dishTypes || []).map(d => `<span class="badge badge-outline me-1">${d}</span>`),
            r.vegetarian ? `<span class="badge badge-chef me-1">Vegetarian</span>` : '',
            r.vegan      ? `<span class="badge badge-chef me-1">Vegan</span>` : '',
            r.glutenFree ? `<span class="badge badge-outline me-1">Gluten Free</span>` : '',
        ].filter(Boolean);
        badgesEl.innerHTML = badges.join('');
    }

    // Summary
    const summaryEl = document.getElementById('recipeSummary');
    if (summaryEl && r.summary) {
        const plain = r.summary.replace(/<[^>]*>/g, '');
        summaryEl.textContent = plain.slice(0, 300) + (plain.length > 300 ? '...' : '');
    }

    // Meta
    setHtml('recipeTime',     r.readyInMinutes ? `<i class="bi bi-clock me-1 text-chef"></i>${r.readyInMinutes} min` : '');
    setHtml('recipeServings', r.servings       ? `<i class="bi bi-people me-1 text-chef"></i>${r.servings} servings` : '');

    // Nutrition
    const nutrients = r.nutrition?.nutrients || [];
    const find = (name) => nutrients.find(n => n.name === name);
    const cal  = find('Calories');
    const prot = find('Protein');
    const fat  = find('Fat');
    const carb = find('Carbohydrates');

    const nutritionEl = document.getElementById('nutritionCards');
    if (nutritionEl && (cal || prot || fat || carb)) {
        nutritionEl.innerHTML = [
            { label: 'Calories',     n: cal  },
            { label: 'Protein',      n: prot },
            { label: 'Fat',          n: fat  },
            { label: 'Carbohydrates',n: carb },
        ].filter(x => x.n).map(({ label, n }) => `
            <div class="col-6 col-md-3">
                <div class="card nutrition-card">
                    <div class="nutrition-value">${Math.round(n.amount)}${n.unit}</div>
                    <div class="nutrition-label">${label}</div>
                </div>
            </div>`).join('');
    }

    // Ingredients
    const ingList = document.getElementById('ingredientList');
    if (ingList && r.extendedIngredients?.length) {
        ingList.innerHTML = r.extendedIngredients.map((ing, i) => `
            <li class="ingredient-item" data-index="${i}" onclick="toggleIngredient(this)">
                <i class="bi bi-circle"></i>
                <span>${escHtml(ing.original || ing.name)}</span>
            </li>`).join('');
    }

    // Instructions
    const steps = r.analyzedInstructions?.[0]?.steps || [];
    const stepsEl = document.getElementById('instructionSteps');
    if (stepsEl) {
        if (steps.length) {
            stepsEl.innerHTML = steps.map(s => `
                <li class="step-card d-flex gap-3">
                    <span class="step-number shadow-sm">${s.number}</span>
                    <p class="mb-0 text-muted" style="line-height: 1.6;">${escHtml(s.step)}</p>
                </li>`).join('');
        } else if (r.instructions) {
            // Fallback: plain-text instructions from Spoonacular
            const plainSteps = r.instructions.replace(/<[^>]*>/g, '').split(/\n+/).filter(s => s.trim());
            if (plainSteps.length) {
                stepsEl.innerHTML = plainSteps.map((s, i) => `
                    <li class="step-card d-flex gap-3">
                        <span class="step-number shadow-sm">${i + 1}</span>
                        <p class="mb-0 text-muted" style="line-height: 1.6;">${escHtml(s.trim())}</p>
                    </li>`).join('');
            } else {
                stepsEl.innerHTML = '<li class="text-muted">No instructions available.</li>';
            }
        } else {
            stepsEl.innerHTML = '<li class="text-muted">No instructions available.</li>';
        }
    }

    // Show content, hide skeleton
    document.getElementById('detailSkeleton')?.classList.add('d-none');
    document.getElementById('detailContent')?.classList.remove('d-none');

    // Show action buttons only if logged in (JWT-based, not PHP session)
    if (Auth.isLoggedIn()) {
        const actionButtons = document.getElementById('actionButtons');
        if (actionButtons) actionButtons.style.display = '';
    }

    // Fav button
    document.getElementById('favBtn')?.addEventListener('click', () => toggleFav(r));

    // Add to plan button
    document.getElementById('addToPlanBtn')?.addEventListener('click', () => {
        if (!Auth.isLoggedIn()) { showToast('Please login first', 'info'); return; }
        window.location.href = APP_URL + '/meal-planner.php?add=' + r.id + '&title=' + encodeURIComponent(r.title) + '&image=' + encodeURIComponent(r.image || '');
    });
}

function toggleIngredient(el) {
    el.classList.toggle('checked');
    const icon = el.querySelector('i');
    icon.className = el.classList.contains('checked') ? 'bi bi-check-circle-fill' : 'bi bi-circle';
}

async function checkFavState(recipeId) {
    if (!Auth.isLoggedIn()) return;
    // Only fetch favorites once and cache in localStorage
    const cached = JSON.parse(localStorage.getItem('chefmate_fav_ids') || '[]');
    const btn = document.getElementById('favBtn');
    if (!btn) return;
    if (cached.includes(recipeId)) {
        btn.classList.add('btn-danger');
        btn.classList.remove('btn-outline-danger');
        btn.innerHTML = '<i class="bi bi-heart-fill me-2"></i>Saved';
        btn.dataset.saved = '1';
    }
}

async function toggleFav(r) {
    if (!Auth.isLoggedIn()) { showToast('Please login to save favorites', 'info'); return; }
    const btn   = document.getElementById('favBtn');
    const saved = btn?.dataset.saved === '1';

    if (saved) {
        const res = await apiFetch(
            `${APP_URL}/api/favorites/index.php?recipe_id=${r.id}`,
            { method: 'DELETE' }
        );
        if (res?.ok) {
            btn.classList.remove('btn-danger');
            btn.classList.add('btn-outline-danger');
            btn.innerHTML = '<i class="bi bi-heart me-2"></i>Save to Favorites';
            btn.dataset.saved = '0';
            showToast('Removed from favorites', 'info');
        }
    } else {
        const res = await apiFetch(APP_URL + '/api/favorites/index.php', {
            method: 'POST',
            body: JSON.stringify({
                recipe_id:        r.id,
                title:            r.title,
                image:            r.image,
                ready_in_minutes: r.readyInMinutes,
                servings:         r.servings,
                summary:          (r.summary || '').replace(/<[^>]*>/g,'').slice(0,500),
            }),
        });
        if (res?.ok) {
            btn.classList.add('btn-danger');
            btn.classList.remove('btn-outline-danger');
            btn.innerHTML = '<i class="bi bi-heart-fill me-2"></i>Saved';
            btn.dataset.saved = '1';
            showToast('Added to favorites ❤️', 'success');
        }
    }
}

function showDetailSkeleton() {
    document.getElementById('detailSkeleton')?.classList.remove('d-none');
    document.getElementById('detailContent')?.classList.add('d-none');
}

function setHtml(id, html) {
    const el = document.getElementById(id);
    if (el) el.innerHTML = html;
}

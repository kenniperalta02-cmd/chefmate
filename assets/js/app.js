/**
 * ChefMate – Core App JS
 * Handles: auth state, toast notifications, theme toggle, logout
 */

const APP_URL = document.querySelector('meta[name="app-url"]')?.content
    || window.location.origin + '/chefmate';

// ── Auth Token ────────────────────────────────────────────────────────────────
const Auth = {
    getToken:    ()      => localStorage.getItem('chefmate_token'),
    setToken:    (t)     => localStorage.setItem('chefmate_token', t),
    removeToken: ()      => localStorage.removeItem('chefmate_token'),
    getUser:     ()      => { try { return JSON.parse(localStorage.getItem('chefmate_user')); } catch { return null; } },
    setUser:     (u)     => localStorage.setItem('chefmate_user', JSON.stringify(u)),
    removeUser:  ()      => localStorage.removeItem('chefmate_user'),
    isLoggedIn:  ()      => !!Auth.getToken(),
    clear:       ()      => { Auth.removeToken(); Auth.removeUser(); },
};

// ── Fetch Wrapper ─────────────────────────────────────────────────────────────
async function apiFetch(url, options = {}) {
    const token = Auth.getToken();
    const headers = { 'Content-Type': 'application/json', ...(options.headers || {}) };
    if (token) headers['Authorization'] = `Bearer ${token}`;

    const res = await fetch(url, { ...options, headers });
    const data = await res.json().catch(() => ({}));

    if (res.status === 401) {
        Auth.clear();
        showToast('Session expired. Please log in again.', 'info');
        setTimeout(() => { window.location.href = APP_URL + '/login.php'; }, 1000);
        return;
    }
    return { ok: res.ok, status: res.status, data };
}

// ── Toast Notifications ───────────────────────────────────────────────────────
function showToast(message, type = 'info') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const icons = { success: 'bi-check-circle-fill text-success',
                    error:   'bi-x-circle-fill text-danger',
                    info:    'bi-info-circle-fill text-chef' };

    const id   = 'toast-' + Date.now();
    const html = `
        <div id="${id}" class="toast toast-${type} align-items-center show" role="alert">
            <div class="d-flex align-items-center p-3 gap-2">
                <i class="bi ${icons[type] || icons.info} fs-5"></i>
                <div class="me-auto">${message}</div>
                <button type="button" class="btn-close btn-close-sm ms-2"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>`;

    container.insertAdjacentHTML('beforeend', html);
    const el = document.getElementById(id);
    setTimeout(() => el?.remove(), 3500);
}

// ── Dark / Light Mode ─────────────────────────────────────────────────────────
(function initTheme() {
    const saved = localStorage.getItem('chefmate_theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', saved);
    updateThemeIcon(saved);
})();

function updateThemeIcon(theme) {
    const cls = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    const icon = document.getElementById('themeIcon');
    if (icon) icon.className = cls;
    const iconMobile = document.getElementById('themeIconMobile');
    if (iconMobile) iconMobile.className = cls;
}

// ── HTML Escape Utility (available globally across all pages) ─────────────────
function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;')
                      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('DOMContentLoaded', () => {
    // Theme toggle (desktop + mobile)
    function applyThemeToggle(current) {
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('chefmate_theme', next);
        updateThemeIcon(next);
    }
    document.getElementById('themeToggle')?.addEventListener('click', () => {
        applyThemeToggle(document.documentElement.getAttribute('data-bs-theme'));
    });
    document.getElementById('themeToggleMobile')?.addEventListener('click', () => {
        applyThemeToggle(document.documentElement.getAttribute('data-bs-theme'));
    });

    // Logout
    document.getElementById('logoutBtn')?.addEventListener('click', async (e) => {
        e.preventDefault();
        Auth.clear();
        // Clear server session cookie
        await fetch(APP_URL + '/api/auth/logout.php', { method: 'POST' }).catch(() => {});
        showToast('Logged out successfully', 'success');
        setTimeout(() => window.location.href = APP_URL + '/', 600);
    });

    // Sync JWT to PHP session on page load (so PHP requireAuth() works)
    const token = Auth.getToken();
    if (token && !document.cookie.includes('chefmate_token')) {
        fetch(APP_URL + '/api/auth/session-sync.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ token }),
        }).catch(() => {});
    }

    // Stagger animation for cards
    document.querySelectorAll('.stagger-item').forEach((el, i) => {
        el.style.animationDelay = `${i * 0.06}s`;
    });
});

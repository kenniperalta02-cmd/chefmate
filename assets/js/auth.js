/**
 * ChefMate – Auth JS (login + register forms)
 */

document.addEventListener('DOMContentLoaded', () => {

    // ── Login ─────────────────────────────────────────────────────────────────
    document.getElementById('loginForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn   = document.getElementById('loginBtn');
        const email = document.getElementById('loginEmail').value.trim();
        const pass  = document.getElementById('loginPassword').value;

        if (!btn.dataset.label) btn.dataset.label = btn.textContent.trim();

        setLoading(btn, true);
        clearError('loginError');

        const res = await apiFetch(APP_URL + '/api/auth/login.php', {
            method: 'POST',
            body: JSON.stringify({ email, password: pass }),
        });

        setLoading(btn, false);

        if (res?.ok) {
            Auth.setToken(res.data.token);
            Auth.setUser(res.data.user);
            showToast(`Welcome back, ${res.data.user.name}!`, 'success');
            setTimeout(() => window.location.href = APP_URL + '/recipes.php', 600);
        } else {
            showError('loginError', res?.data?.message || 'Login failed');
        }
    });

    // ── Register ──────────────────────────────────────────────────────────────
    document.getElementById('registerForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn      = document.getElementById('registerBtn');
        const name     = document.getElementById('regName').value.trim();
        const email    = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value;

        if (!btn.dataset.label) btn.dataset.label = btn.textContent.trim();

        setLoading(btn, true);
        clearError('registerError');

        const res = await apiFetch(APP_URL + '/api/auth/register.php', {
            method: 'POST',
            body: JSON.stringify({ name, email, password }),
        });

        setLoading(btn, false);

        if (res?.ok) {
            Auth.setToken(res.data.token);
            Auth.setUser(res.data.user);
            showToast(`Welcome to ChefMate, ${res.data.user.name}!`, 'success');
            setTimeout(() => window.location.href = APP_URL + '/recipes.php', 600);
        } else {
            showError('registerError', res?.data?.message || 'Registration failed');
        }
    });

    // ── Password strength ─────────────────────────────────────────────────────
    document.getElementById('regPassword')?.addEventListener('input', function () {
        const p   = this.value;
        const bar = document.getElementById('strengthBar');
        const lbl = document.getElementById('strengthLabel');
        if (!bar || !lbl) return;

        let strength = 0;
        if (p.length >= 8)          strength++;
        if (/[A-Z]/.test(p))        strength++;
        if (/[0-9]/.test(p))        strength++;
        if (/[^A-Za-z0-9]/.test(p)) strength++;

        const levels = [
            { w: '0%',   cls: '',          label: '' },
            { w: '33%',  cls: 'bg-danger', label: 'Weak' },
            { w: '66%',  cls: 'bg-warning',label: 'Fair' },
            { w: '85%',  cls: 'bg-info',   label: 'Good' },
            { w: '100%', cls: 'bg-success',label: 'Strong' },
        ];
        const lvl = levels[Math.min(strength, 4)];
        bar.style.width = lvl.w;
        bar.className   = `password-strength-bar ${lvl.cls}`;
        lbl.textContent = lvl.label ? `Strength: ${lvl.label}` : '';
    });

    // ── Toggle password visibility ────────────────────────────────────────────
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            if (!input) return;
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.querySelector('i').className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
        });
    });
});

function setLoading(btn, loading) {
    if (!btn) return;
    btn.disabled = loading;
    btn.innerHTML = loading
        ? '<span class="spinner-border spinner-border-sm me-2"></span>Please wait...'
        : btn.dataset.label || 'Submit';
}

function showError(id, msg) {
    const el = document.getElementById(id);
    if (el) { el.textContent = msg; el.classList.remove('d-none'); }
}

function clearError(id) {
    const el = document.getElementById(id);
    if (el) { el.textContent = ''; el.classList.add('d-none'); }
}

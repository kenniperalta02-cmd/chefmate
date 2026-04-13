/**
 * ChefMate – Profile Page JS
 */

document.addEventListener('DOMContentLoaded', () => {
    if (!Auth.isLoggedIn()) {
        window.location.href = APP_URL + '/login.php';
        return;
    }

    const editProfileForm = document.getElementById('editProfileForm');
    const profileError = document.getElementById('profileError');
    const saveProfileBtn = document.getElementById('saveProfileBtn');

    if (editProfileForm) {
        editProfileForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            profileError.classList.add('d-none');
            
            const name = document.getElementById('editName').value.trim();
            const email = document.getElementById('editEmail').value.trim();

            if (!name || !email) {
                profileError.textContent = 'Name and email are required.';
                profileError.classList.remove('d-none');
                return;
            }

            setLoading(saveProfileBtn, true);

            try {
                const res = await apiFetch(APP_URL + '/api/auth/update_profile.php', {
                    method: 'PUT',
                    body: JSON.stringify({ name, email })
                });

                if (res && res.ok) {
                    showToast('Profile updated successfully!', 'success');
                    
                    // Update UI immediately
                    document.getElementById('profileNameDisplay').textContent = name;
                    document.getElementById('profileEmailDisplay').textContent = email;
                    document.getElementById('profileInitials').textContent = name.substring(0, 1).toUpperCase();

                    // Close modal
                    const modalEl = document.getElementById('editProfileModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                } else {
                    profileError.textContent = res?.data?.error || 'Failed to update profile. Please try again.';
                    profileError.classList.remove('d-none');
                }
            } catch (err) {
                profileError.textContent = 'A network error occurred.';
                profileError.classList.remove('d-none');
            } finally {
                setLoading(saveProfileBtn, false);
            }
        });
    }

    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', async () => {
            setLoading(confirmDeleteBtn, true);
            try {
                const res = await apiFetch(APP_URL + '/api/auth/delete_account.php', {
                    method: 'DELETE'
                });

                if (res && res.ok) {
                    // Force log out client-side
                    localStorage.removeItem('chefmate_token');
                    window.location.href = APP_URL + '/login.php';
                } else {
                    showToast(res?.data?.error || 'Failed to delete account.', 'error');
                    setLoading(confirmDeleteBtn, false);
                }
            } catch (err) {
                showToast('A network error occurred.', 'error');
                setLoading(confirmDeleteBtn, false);
            }
        });
    }
});

function setLoading(btn, isLoading) {
    if (!btn) return;
    if (isLoading) {
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
    } else {
        btn.disabled = false;
        btn.innerHTML = btn.getAttribute('data-label') || 'Submit';
    }
}

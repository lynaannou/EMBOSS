(function () {

async function renderAuthUI() {
    const auth = document.getElementById('auth-container');
    if (!auth) return;

    // 🔥 ALWAYS RESET HEADER FIRST (prevents duplicates)
    auth.innerHTML = '';

    try {
        const res = await fetch('../../backend/whoami.php', {
            credentials: 'include'
        });
        const data = await res.json();

        // ❌ NOT LOGGED IN → show auth links only
        if (!data.loggedIn) {
            auth.innerHTML = `
                <a href="user.html" class="auth-button">Sign Up</a>
                <a href="login.html" class="auth-button">Log In</a>
            `;
            return;
        }

        // ✅ LOGGED IN → show profile icon only
        const img = document.createElement('img');
        img.id = 'profile-pic';
        img.className = 'login-icon';
        img.alt = 'Profil utilisateur';
        img.src = 'avatar1.jpeg';
        img.style.cursor = 'pointer';

        // ✅ ABSOLUTE PATH (FIXES REDIRECT ISSUE)
        img.addEventListener('click', () => {
            window.location.href = '/frontend/HTML/profile.html';
        });

        auth.appendChild(img);

    } catch (e) {
        console.error('Auth check failed', e);
    }
}

// 🔐 REAL logout (server-side session destroy)
window.logout = async function () {
    try {
        await fetch('../../backend/logout.php', {
            method: 'POST',
            credentials: 'include'
        });
    } catch (e) {
        console.error('Logout failed', e);
    }

    // Redirect after logout
    window.location.href = '/frontend/HTML/home.html';
};

// Run once DOM is ready
document.addEventListener('DOMContentLoaded', renderAuthUI);

})();

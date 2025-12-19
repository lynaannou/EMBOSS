(function () {

async function renderAuthUI() {
    const auth = document.getElementById('auth-container');
    if (!auth) return;

    try {
        const res = await fetch('../../backend/whoami.php', {
            credentials: 'include'
        });
        const data = await res.json();

        if (!data.loggedIn) {
            auth.innerHTML = `
                <a href="user.html" class="auth-button">Sign Up</a>
                <a href="login.html" class="auth-button">Log In</a>
                <img id="profile-pic" class="login-icon" style="display:none" />
            `;
            return;
        }

        // Logged in → show profile icon
        auth.innerHTML = '';
        const img = document.createElement('img');
        img.id = 'profile-pic';
        img.className = 'login-icon';
        img.alt = 'Profil utilisateur';
        img.src = 'avatar1.jpeg';
        img.style.cursor = 'pointer';
        img.addEventListener('click', () => {
            window.location.href = 'profile.html';
        });
        auth.appendChild(img);

    } catch (e) {
        console.error('Auth check failed', e);
    }
}

// REAL logout (server-side)
window.logout = async function () {
    await fetch('../../backend/logout.php', {
        method: 'POST',
        credentials: 'include'
    });
    window.location.href = 'home.html';
};

document.addEventListener('DOMContentLoaded', renderAuthUI);

})();

(function () {
  const banner = document.getElementById('cookie-banner');
  if (!banner) return;

  // Check if user already acknowledged
  if (localStorage.getItem('cookiesAccepted') === 'true') {
    return;
  }

  banner.style.display = 'block';

  document.getElementById('cookie-accept').addEventListener('click', () => {
    localStorage.setItem('cookiesAccepted', 'true');
    banner.style.display = 'none';
  });
})();

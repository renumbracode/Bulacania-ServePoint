(function () {
  // Lucide icons
  function renderIcons() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
  }
  renderIcons();

  // Theme toggle (dark mode)
  const themeToggle = document.getElementById('themeToggle');
  const themeToggleIcon = document.getElementById('themeToggleIcon');
  const themeToggleLabel = document.getElementById('themeToggleLabel');

  function currentTheme() {
    return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  }

  function applyTheme(theme, persist) {
    const next = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', next);
    document.documentElement.setAttribute('data-bs-theme', next);
    if (persist) {
      try { localStorage.setItem('bsp_theme', next); } catch (e) {}
    }
    if (themeToggle) {
      const isDark = next === 'dark';
      themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      themeToggle.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode');
      if (themeToggleLabel) themeToggleLabel.textContent = isDark ? 'Light mode' : 'Dark mode';
      if (themeToggleIcon) themeToggleIcon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
      renderIcons();
    }
  }

  // Sync toggle UI with theme applied by early head script
  applyTheme(currentTheme(), false);

  if (themeToggle) {
    themeToggle.addEventListener('click', function () {
      applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true);
    });
  }

  // Mobile sidebar toggle
  const sidebar = document.getElementById('appSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const toggle = document.getElementById('sidebarToggle');

  function openSidebar() {
    if (sidebar) sidebar.classList.add('show');
    if (overlay) overlay.classList.add('show');
  }
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('show');
    if (overlay) overlay.classList.remove('show');
  }

  if (toggle) toggle.addEventListener('click', function () {
    if (sidebar && sidebar.classList.contains('show')) closeSidebar(); else openSidebar();
  });
  if (overlay) overlay.addEventListener('click', closeSidebar);

  // Auto-dismiss flash alerts after 5s
  document.querySelectorAll('[data-auto-dismiss="true"]').forEach(function (el) {
    setTimeout(function () {
      el.classList.remove('show');
      el.classList.add('fade');
      setTimeout(function () { el.remove(); }, 200);
    }, 5000);
  });
})();

/* Walking cats overlay */
(function () {
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const STORAGE_KEY = 'bsp_walking_cats';
  function isEnabled() {
    try { return localStorage.getItem(STORAGE_KEY) !== 'off'; } catch (e) { return true; }
  }
  function setEnabled(v) {
    try { localStorage.setItem(STORAGE_KEY, v ? 'on' : 'off'); } catch (e) {}
  }

  function catSvg(color, accent) {
    return `
<svg viewBox="0 0 120 90" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <g>
    <!-- tail -->
    <path d="M95 52 C108 42, 114 34, 110 24" fill="none" stroke="${accent}" stroke-width="5" stroke-linecap="round">
      <animate attributeName="d" dur="0.8s" repeatCount="indefinite"
        values="M95 52 C108 42, 114 34, 110 24; M95 52 C108 48, 116 44, 114 36; M95 52 C108 42, 114 34, 110 24"/>
    </path>
    <!-- body -->
    <ellipse cx="62" cy="56" rx="34" ry="18" fill="${color}"/>
    <ellipse cx="62" cy="60" rx="22" ry="11" fill="${accent}" opacity="0.35"/>
    <!-- head -->
    <circle cx="30" cy="44" r="16" fill="${color}"/>
    <!-- ears -->
    <polygon points="18,34 24,18 30,32" fill="${color}"/>
    <polygon points="30,32 36,18 42,34" fill="${color}"/>
    <polygon points="21,33 24,23 28,32" fill="#F3B7B2"/>
    <polygon points="32,32 36,23 39,33" fill="#F3B7B2"/>
    <!-- face -->
    <circle cx="25" cy="42" r="2.2" fill="#2C2A29"/>
    <circle cx="35" cy="42" r="2.2" fill="#2C2A29"/>
    <circle cx="25.7" cy="41.2" r="0.7" fill="#fff"/>
    <circle cx="35.7" cy="41.2" r="0.7" fill="#fff"/>
    <path d="M29 47 L31 49 L33 47 Z" fill="#E78C8C"/>
    <path d="M31 49 L31 52" stroke="#7A5A58" stroke-width="1.2" stroke-linecap="round"/>
    <path d="M31 52 C28 55, 25 54, 24 52" fill="none" stroke="#7A5A58" stroke-width="1.2" stroke-linecap="round"/>
    <path d="M31 52 C34 55, 37 54, 38 52" fill="none" stroke="#7A5A58" stroke-width="1.2" stroke-linecap="round"/>
    <!-- whiskers -->
    <line x1="10" y1="45" x2="20" y2="47" stroke="#7A5A58" stroke-width="1"/>
    <line x1="10" y1="50" x2="20" y2="50" stroke="#7A5A58" stroke-width="1"/>
    <line x1="40" y1="47" x2="50" y2="45" stroke="#7A5A58" stroke-width="1"/>
    <line x1="40" y1="50" x2="50" y2="50" stroke="#7A5A58" stroke-width="1"/>
    <!-- legs -->
    <g>
      <rect x="42" y="68" width="6" height="16" rx="3" fill="${accent}">
        <animateTransform attributeName="transform" type="rotate" values="-10 45 70;10 45 70;-10 45 70" dur="0.45s" repeatCount="indefinite"/>
      </rect>
      <rect x="54" y="68" width="6" height="16" rx="3" fill="${accent}">
        <animateTransform attributeName="transform" type="rotate" values="10 57 70;-10 57 70;10 57 70" dur="0.45s" repeatCount="indefinite"/>
      </rect>
      <rect x="72" y="68" width="6" height="16" rx="3" fill="${accent}">
        <animateTransform attributeName="transform" type="rotate" values="-10 75 70;10 75 70;-10 75 70" dur="0.45s" repeatCount="indefinite"/>
      </rect>
      <rect x="84" y="68" width="6" height="16" rx="3" fill="${accent}">
        <animateTransform attributeName="transform" type="rotate" values="10 87 70;-10 87 70;10 87 70" dur="0.45s" repeatCount="indefinite"/>
      </rect>
    </g>
    <!-- collar -->
    <rect x="38" y="56" width="12" height="4" rx="2" fill="#D94B45"/>
    <circle cx="44" cy="62" r="2.5" fill="#F0A43A"/>
  </g>
</svg>`;
  }

  const cats = [
    { color: '#F2C9A0', accent: '#D89B6A' },
    { color: '#B9B3AE', accent: '#8F8882' },
    { color: '#F6E3C8', accent: '#E0BE8A' }
  ];

  let layer = null;
  let toggle = null;

  function makeCat(i) {
    const c = cats[i % cats.length];
    const el = document.createElement('div');
    el.className = 'walking-cat';
    const reverse = i % 2 === 1;
    if (!reverse) el.classList.add('flip');
    const duration = 18 + i * 5;
    const delay = i * 6;
    const size = 54 + (i % 2) * 10;
    el.style.width = size + 'px';
    el.style.height = Math.round(size * 0.75) + 'px';
    el.style.bottom = (6 + (i % 2) * 2) + 'px';
    el.style.animation = (reverse ? 'catWalkAcrossReverse ' : 'catWalkAcross ') + duration + 's linear ' + delay + 's infinite, catBob 0.6s ease-in-out infinite';
    el.style.opacity = '0.95';
    el.innerHTML = catSvg(c.color, c.accent);
    return el;
  }

  function build() {
    if (layer) return;
    layer = document.createElement('div');
    layer.className = 'cat-layer';
    layer.setAttribute('aria-hidden', 'true');
    for (let i = 0; i < 3; i++) layer.appendChild(makeCat(i));
    document.body.appendChild(layer);
  }

  function remove() {
    if (layer && layer.parentNode) layer.parentNode.removeChild(layer);
    layer = null;
  }

  function sync() {
    const on = isEnabled();
    if (on) build(); else remove();
    if (toggle) {
      toggle.textContent = '🐾';
      toggle.setAttribute('aria-label', on ? 'Hide walking cats' : 'Show walking cats');
      toggle.setAttribute('title', on ? 'Hide walking cats' : 'Show walking cats');
      toggle.style.opacity = on ? '1' : '0.65';
    }
  }

  toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'cat-toggle';
  toggle.addEventListener('click', function () {
    setEnabled(!isEnabled());
    sync();
  });
  document.body.appendChild(toggle);
  sync();
})();

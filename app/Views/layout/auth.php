<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Bulacania ServePoint</title>
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('bsp_theme');
          var theme = (saved === 'dark' || saved === 'light')
            ? saved
            : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
          document.documentElement.setAttribute('data-theme', theme);
          document.documentElement.setAttribute('data-bs-theme', theme);
        } catch (e) {
          document.documentElement.setAttribute('data-theme', 'light');
          document.documentElement.setAttribute('data-bs-theme', 'light');
        }
      })();
    </script>
    <link rel="icon" type="image/png" href="<?= esc(brand_mark_url()) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      :root {
        --burgundy: #762D32;
        --burgundy-dark: #5a2528;
        --golden-yellow: #E9AD49;
        --warm-cream: #FFF9F0;
        --white: #FFFFFF;
        --border-gray: #E2E2E2;
        --radius-sm: 12px;
        --radius-lg: 24px;
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,.1), 0 1px 3px 0 rgba(0,0,0,.08);
        --shadow-lg: 0 10px 15px -3px rgba(0,0,0,.1), 0 4px 6px -2px rgba(0,0,0,.05);
        --transition: 200ms cubic-bezier(0.4, 0, 0.2, 1);
      }
      * { box-sizing: border-box; }
      html, body { height: 100%; }
      body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: var(--warm-cream);
        color: #1f1a17;
        -webkit-font-smoothing: antialiased;
        overflow-x: hidden;
      }
      html[data-theme="dark"] body { background: #171413; color: #F3EEEB; }
      a { color: inherit; text-decoration: none; }
      img { max-width: 100%; border: 0; }
      @media (prefers-reduced-motion: reduce) {
        * { transition: none !important; animation: none !important; }
      }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=6') ?>">
</head>
<body>
    <button class="theme-toggle auth-theme-toggle" id="themeToggle" type="button" aria-label="Switch to dark mode" title="Switch to dark mode" style="position:fixed;top:16px;right:16px;z-index:1100;">
        <i data-lucide="moon" id="themeToggleIcon" style="width:16px;height:16px;"></i>
        <span id="themeToggleLabel">Dark mode</span>
    </button>
    <?= $this->renderSection('content') ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
      function renderIcons() {
        if (window.lucide) { window.lucide.createIcons(); }
      }
      renderIcons();

      // Theme toggle
      (function () {
        const btn = document.getElementById('themeToggle');
        const icon = document.getElementById('themeToggleIcon');
        const label = document.getElementById('themeToggleLabel');
        function currentTheme() {
          return document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
        }
        function applyTheme(theme, persist) {
          const next = theme === 'dark' ? 'dark' : 'light';
          document.documentElement.setAttribute('data-theme', next);
          document.documentElement.setAttribute('data-bs-theme', next);
          if (persist) { try { localStorage.setItem('bsp_theme', next); } catch (e) {} }
          const isDark = next === 'dark';
          if (btn) { btn.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode'); btn.setAttribute('title', isDark ? 'Switch to light mode' : 'Switch to dark mode'); }
          if (label) label.textContent = isDark ? 'Light mode' : 'Dark mode';
          if (icon) icon.setAttribute('data-lucide', isDark ? 'sun' : 'moon');
          renderIcons();
        }
        applyTheme(currentTheme(), false);
        if (btn) btn.addEventListener('click', function () { applyTheme(currentTheme() === 'dark' ? 'light' : 'dark', true); });
      })();
      
      // Password visibility toggle
      function togglePasswordVisibility(element) {
        const input = element.previousElementSibling;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        const icon = element.querySelector('i');
        if (icon) {
          icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
        }
        renderIcons();
      }
      
      // Prevent form double submission
      const loginForm = document.querySelector('#loginForm');
      if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
          const submitBtn = this.querySelector('.btn-login');
          if (submitBtn.classList.contains('processing')) {
            e.preventDefault();
            return;
          }
          submitBtn.classList.add('processing');
          submitBtn.disabled = true;
          setTimeout(() => {
            submitBtn.classList.remove('processing');
            submitBtn.disabled = false;
          }, 3000);
        });
      }
    </script>
</body>
</html>
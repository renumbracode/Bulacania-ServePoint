# Bulacania ServePoint

A CodeIgniter 4-based carinderia (small restaurant) management system.

---

## Overview

Bulacania ServePoint helps you manage sales, inventory, customers, and reports for your carinderia business. This version includes numerous UI/UX improvements, dark mode support, and operational enhancements.

---

## Recent Changes (v2.0)

### UI/UX Refresh
- **Dashboard**: Cleaner metric cards, icon badges, subtle gradient/glass accents, improved spacing/typography, responsive panels/tables with hover states.
- **Light mode**: Light metric cards and light Quick Links cards.
- **Dark mode**: Dark versions of all cards, with system preference persisted in `localStorage` key `bsp_theme`.
- **SIGN IN button**: Burgundy (`#762D32`).
- **Recent Activity/Activity Logs**: Removed from dashboard overview.
- **Panel reordering**: Recent Sales left; Top Selling Items, Low Stock Alerts, Quick Links right.

### Renaming: Utang → Credit
- All user-facing text renamed from "Utang" to "Credit" across:
  - Dashboard summary pills, sidebar navigation
  - POS payment method button and prompts
  - Reports labels and chart legends
  - Sales/receipt payment labels
  - Customer page titles and messages
- **Internal identifiers unchanged**: `method: 'utang'`, DB keys, routes, and filenames remain as-is to avoid breaking logic.

### Dark Mode (system-wide)
- Added `data-theme` / `data-bs-theme` on `<html>`.
- Preference saved in `localStorage` key `bsp_theme`.
- System preference fallback if no saved preference.
- Dark mode toggles in both main and auth layouts.
- Dark overrides for dashboard, POS, and auth pages.

### Walking Cats (2D SVG overlay)
- 3 small 2D SVG cats walk across the bottom of the screen.
- Cats appear to walk **forward** (not backward) — fixed flip logic in `app.js`.
- Each cat has independent speed, size, and direction.
- Respects `prefers-reduce-motion` (disables animation).
- Toggle button (bottom-right, 🐾) to turn on/off; preference saved in `localStorage` key `bsp_walking_cats`.
- Cats use `pointer-events: none` so they never block clicks.

### POS Dark-Mode Tweaks
- Inline styles converted from hardcoded light colors to theme variables (`var(--surface)`, `var(--surface-alt)`, `var(--ink)`, `var(--ink-muted)`, `var(--line)`).
- Dark-mode hover/active states for category pills, cart, qty controls, payment buttons.
- Dark overrides for `btn-outline-dark` / `btn-outline-warning`.

### Logo Cleanup
- Removed leftover white background pixels from the served logo PNG (`public/assets/brand/Bulacania Carinderia Logo.png`).
- Added `?v=2` cache-bust query to `brand_logo_url()` and `brand_mark_url()` in `app/Helpers/app_helper.php`.
- White outline from CSS `drop-shadow()` preserved; only stray near-zero-alpha ghosts were removed.

### Overlapping Card Fix
- Credit summary card on the customers page rebuilt as `.credit-summary-card` with proper flex layout, spacing, and dark-mode styling to prevent label/icon overlap.

---

## Installation & Setup

1. Copy `env` to `.env` and set `app.baseURL`.
2. Configure your web server to point to the `public/` folder (index.php is inside `public/`).
3. Run migrations: `php spark migrate`
4. Seed the database: `php spark db:seed`

---

## Available Scripts

- `php spark migrate` — run database migrations
- `php spark db:seed` — seed default data
- `php spark serve` — start the built-in PHP server

---

## Browser Compatibility

- Works in Chrome, Firefox, Safari, Edge.
- Dark mode respects `prefers-color-scheme`.
- Walking cats respect `prefers-reduce-motion`.

---

## Project Structure

- `app/` — CodeIgniter 4 application code
- `public/` — publicly accessible assets (CSS, JS, images)
- `app/Views/` — PHP view files
- `app/Controllers/` — request handlers
- `app/Services/` — business logic
- `app/Database/` — migrations and seeds
- `public/assets/css/app.css` — main stylesheet
- `public/assets/js/app.js` — walking cats and dark-mode init

---

## License

MIT (or whatever license this project uses).
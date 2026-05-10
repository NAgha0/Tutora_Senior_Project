# Frontend Stack Overview

Technical reference for the Tutora / Senior Project frontend, based on `package.json`, `package-lock.json` (resolved versions), `vite.config.js`, and `resources/css/*` / `resources/js/*`.

---

## 1. Core CSS framework (npm, versioned)

| Package | Declared (`package.json`) | Installed (`package-lock.json`) |
|--------|---------------------------|----------------------------------|
| **Tailwind CSS** | `^4.2.2` | **4.2.2** |
| **@tailwindcss/vite** | `^4.2.2` | **4.2.2** |

Styling is **Tailwind CSS v4** with the **official Vite plugin** (`@tailwindcss/vite`). The entry stylesheet is `resources/css/app.css`, which uses Tailwind v4’s CSS-first setup: `@import "tailwindcss"`, `@source` globs for Blade/JS and Flowbite, and `@theme` for design tokens. A small **custom `@utility`** (`custom-scrollbar`) is also defined.

**Note (parallel legacy/CDN stack):** `resources/views/layouts/app.blade.php` loads **Bootstrap 5.3.3** CSS/JS and **Bootstrap Icons 1.11.3** from jsDelivr. That path is **not** wired through Vite; it coexists with Blade pages that do not use the Vite bundle. Many other screens load **Plus Jakarta Sans** from Google Fonts directly in the Blade `<head>`.

---

## 2. Build tool and configuration

| Tool | Version |
|------|---------|
| **Vite** | **7.3.1** (lockfile; `package.json` has `^7.0.7`) |
| **laravel-vite-plugin** | **2.1.0** |

### `vite.config.js`

- **`laravel-vite-plugin`**: `input` = `resources/css/app.css` and `resources/js/app.js`; `refresh: true` for full-page reload on Blade changes.
- **`@tailwindcss/vite`**: Tailwind processed as a Vite plugin (Tailwind v4 pipeline).
- **Dev server**: `server.watch.ignored` includes `**/storage/framework/views/**` to avoid noisy rebuilds from compiled Blade.

### NPM scripts (`package.json`)

- `build` → `vite build`
- `dev` → `vite`
- `start` → **concurrently** runs `php artisan serve` and `npm run dev`

### Runtime loading

Pages that use this stack include assets with `@vite(['resources/css/app.css', 'resources/js/app.js'])` (for example `welcome.blade.php`, `tutor/dashboard.blade.php`).

---

## 3. UI component libraries and icon sets

### From npm (Vite bundle)

| Library | Version | Role |
|---------|---------|------|
| **Flowbite** | **4.0.1** | Tailwind-first UI components; imported in `resources/js/app.js` as `import 'flowbite'`. `app.css` adds `@source "../../node_modules/flowbite/**/*.js"` so Flowbite’s JS is included in Tailwind content scanning. |
| **Lucide** (`lucide`) | **1.8.0** | Icon set; `createIcons()` in `app.js` with a **curated list** of named exports (for example `LayoutGrid`, `Calendar`, `ChevronDown`). Markup uses `<i data-lucide="...">` patterns in Blade. |

### From CDN (Bootstrap layout)

- **Bootstrap Icons** **1.11.3** (font CSS) where `layouts/app.blade.php` is used.

**Summary:** On Vite pages, **Lucide** is the primary icon approach. **Bootstrap Icons** appear on layouts that still depend on the Bootstrap CDN stack.

---

## 4. Typography and theme colors

### Typography

- **Theme default (`@theme` in `resources/css/app.css`):** `--font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif`.
- **Loading:** Many Blade templates add Google Fonts (`fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=...`). Weights vary by page (commonly 300–800). The Vite-powered tutor dashboard uses a subset (for example 400–800).

### Custom palette (`@theme` in `app.css`)

| Token | Hex | Comment in source |
|-------|-----|-------------------|
| `--color-bg-main` | `#f4f7fa` | Light grey-bluish background |
| `--color-tutora-blue` | `#2563eb` | Primary blue |
| `--color-tutora-pink` | `#f472b6` | Accent pink |
| `--color-sidebar-navy` | `#0f172a` | Deep sidebar |

### Scrollbar utility

The `custom-scrollbar` utility uses thumb color `#cbd5e1` (not exposed as named theme tokens).

---

## 5. JavaScript: charts, animation, and interactivity

| Library | Version | Purpose |
|---------|---------|---------|
| **ApexCharts** | **5.10.6** | Charts; imported in `app.js`, assigned to `window.ApexCharts` for use from inline Blade `<script>` blocks. |
| **animate.css** | **4.1.1** | CSS animation library; `@import "animate.css"` in `app.css` (for example smooth page fades). |
| **Flowbite** | **4.0.1** | Interactive components (dropdowns, modals, etc.). |
| **Axios** | **1.13.6** (lockfile) | HTTP client; `resources/js/bootstrap.js` sets `window.axios` and `X-Requested-With: XMLHttpRequest` for Laravel. |

**Not in `package.json`:** No React, Vue, Svelte, or Alpine.js as application dependencies. The documented Vite entry is **vanilla JS** plus the libraries above.

**Lucide:** Icons are initialized once in `app.js` with an explicit icon map. Any new `data-lucide` name must be imported and registered in `createIcons({ icons: { ... } })` for SVG replacement to work.

---

## 6. One-line summary

**Vite 7 + Laravel Vite plugin, Tailwind CSS 4.2 with `@tailwindcss/vite`, Flowbite 4, Lucide 1.8, ApexCharts 5.10, animate.css 4.1, and Axios; Plus Jakarta Sans and Tutora-themed CSS variables in `@theme`. Some Blade layouts still use Bootstrap 5.3 + Bootstrap Icons from CDN.**

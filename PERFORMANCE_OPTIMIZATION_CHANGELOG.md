# ARTECH DESIGN – PERFORMANCE OPTIMIZATION CHANGELOG

**Date:** 2026-12-22  
**Workspace:** `c:\xampp\htdocs\arkitect`

---

## Implemented Changes

1. **Removed Unused GSAP & ScrollTrigger CDN Scripts (7 pages):**
   - `about.html`, `services.html`, `projects.html`, `contact.html`, `privacy-policy.html`, `terms-of-service.html`, `404.html`.
2. **Removed Unused Google Fonts External `<link>` / `preconnect` Tags (7 pages):**
   - `about.html`, `services.html`, `projects.html`, `contact.html`, `privacy-policy.html`, `terms-of-service.html`, `404.html`.
3. **Fixed Broken Featured Project Image (`index.html`):**
   - Replaced missing `assets/images/projects/residential-interiors-1.png` with verified genuine asset `assets/images/project-images/Residential Interiors/Ramadhar Apt/Foyer c2.webp` (line 648).
4. **Added Missing Marquee Logo Dimensions (`index.html`):**
   - Added `width="180" height="48"` to all 12 `.client-logos` `<img>` elements (lines 115–138).
5. **Added MP4 Browser Caching Rule (`.htaccess`):**
   - Added `ExpiresByType video/mp4 "access plus 1 month"` inside `<IfModule mod_expires.c>`.
6. **Standardized Global Smooth Scrolling & Sticky Navbar Anchor Offsets:**
   - Consolidated `html { scroll-behavior: smooth; scroll-padding-top: calc(var(--navbar-height, 84px) + 16px); }` and `section[id], h1[id], h2[id], h3[id], h4[id] { scroll-margin-top: calc(var(--navbar-height, 84px) + 16px); }` in `css/global.css` (removing the duplicate rule from `css/animations.css`).
   - Added explicit `html { scroll-behavior: auto; }` inside `@media (prefers-reduced-motion: reduce)` in `css/responsive.css`.
   - Removed the duplicate `initSmoothScroll()` click handler from `js/main.js` so `js/animations.js`'s `initSmoothAnchors()` (which honors `prefersReducedMotion()` and `--navbar-height`) is the single JS anchor-scroll handler.
   - Note: Live browser testing across all 14 pages remains **UNVERIFIED** (Chrome DevTools MCP `DevToolsActivePort` unavailable).

---

## Verification Results

- `php -l` on all 16 non-vendor PHP files in `backend/`: **Passed (0 errors)**.
- `node -c` on all 12 JS files in `js/`: **Passed (0 errors)**.
- `audit.js` across all 14 HTML pages, 3 components, and `js/project-data.js`:
  - `221/221` project gallery images in `js/project-data.js` verified present on disk.
  - `0` duplicate IDs, `0` missing `alt` attributes, `0` missing `<h1>`s, `0` GSAP/Google Fonts tags.
  - `Arkitech-bg.mp4` on disk: `246,672,773` bytes (235.25 MB), `636.04`s, `1920x1080`, `avc1` (case mismatch with `arkitech-bg.mp4` in `index.html`).
- Live Chrome Network, Core Web Vitals, interactive gallery/filter/pagination/lightbox/form, and 320px–1920px responsive tests: **UNVERIFIED** (Chrome DevTools MCP `DevToolsActivePort` unavailable).

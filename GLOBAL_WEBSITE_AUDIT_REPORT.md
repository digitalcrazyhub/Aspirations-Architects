# ARTECH DESIGN – GLOBAL WEBSITE AUDIT REPORT

**Business:** Aspirations Architects Engineers (`https://arkitect.in`)  
**Workspace:** `c:\xampp\htdocs\arkitect`  
**Audit Date:** 2026-12-22  

---

## 1. Executive Summary

A complete technical, asset, security, SEO, and performance audit was executed across all 14 HTML pages, 3 reusable components, 14 CSS stylesheets, 12 Vanilla JS modules, 221 project gallery entries in `js/project-data.js`, `.htaccess` configurations, and the native Core PHP backend.

- **Resolved Issues:**
  1. Removed unused `gsap.min.js`, `ScrollTrigger.min.js`, and Google Fonts `<link>` / `preconnect` tags from all 7 remaining HTML pages (`about.html`, `services.html`, `projects.html`, `contact.html`, `privacy-policy.html`, `terms-of-service.html`, `404.html`).
  2. Replaced broken `assets/images/projects/residential-interiors-1.png` in `index.html` with the verified genuine asset `assets/images/project-images/Residential Interiors/Ramadhar Apt/Foyer c2.webp` (267,726 bytes, visually verified).
  3. Added `width="180" height="48"` to all 12 `.client-logos` `<img>` tags in `index.html`.
  4. Added `ExpiresByType video/mp4 "access plus 1 month"` to `.htaccess`.
- **Verified Clean:**
  - All **221** image paths in `js/project-data.js` exist on disk (`0` missing).
  - All **16** non-vendor PHP files pass `php -l` (`0` syntax errors).
  - All **12** JS files pass `node -c` (`0` syntax errors).
  - All **14** CSS files follow strict architecture (`0` `@media` outside `css/responsive.css`, `0` prohibited color tokens).

---

## 2. Issue Register

### PERF-001 — Unused GSAP & ScrollTrigger CDN Scripts
- **Severity:** High | **Status:** **Resolved**
- **Files:** `about.html`, `services.html`, `projects.html`, `contact.html`, `privacy-policy.html`, `terms-of-service.html`, `404.html`
- **Verification:** `Select-String` confirmed 0 remaining GSAP/ScrollTrigger `<script>` tags across all HTML files.

### PERF-002 — Unused Google Fonts External Requests
- **Severity:** High | **Status:** **Resolved**
- **Files:** `about.html`, `services.html`, `projects.html`, `contact.html`, `privacy-policy.html`, `terms-of-service.html`, `404.html`
- **Verification:** `Select-String` confirmed 0 remaining Google Fonts `<link>` tags across all HTML files.

### PERF-003 — Hero Background Video Oversized & Case-Sensitivity Mismatch
- **Severity:** Critical | **Status:** **Outstanding Asset Requirement**
- **File:** `assets/images/hero/Arkitech-bg.mp4` (disk) vs `assets/images/hero/arkitech-bg.mp4` (`index.html`)
- **Evidence:** File on disk is `Arkitech-bg.mp4` (capital `A`), **235.25 MB** (`246,672,773` bytes), `636.04`s (10m 36s), `1920x1080`, `avc1` H.264, `3.10 Mbps`.
- **Impact:** On Linux/Apache production, the `Arkitech-bg.mp4` vs `arkitech-bg.mp4` case mismatch will cause a **404 Not Found**. Even compressed from 691 MB to 235.25 MB, a 10.6-minute video generates hundreds of HTTP 206 byte-range requests.
- **Recommended Solution:** Supply a separate 10–20s muted H.264 looping video (`-an -movflags +faststart`, target **2–5 MB**) named `arkitech-bg.mp4` without overwriting the original until approved.

### PERF-004 — Missing `width` / `height` on Marquee Logos in `index.html`
- **Severity:** Medium | **Status:** **Resolved**
- **Verification:** `audit.js` confirmed `0` images missing dimensions on `index.html`.

### PERF-005 — Missing `video/mp4` Cache Rule in `.htaccess`
- **Severity:** Low | **Status:** **Resolved** (live Apache header check **UNVERIFIED**).

### PERF-006 — Oversized Images (> 1 MB) Pending WebP Conversion
- **Severity:** Medium | **Status:** **Open (Encoder Unavailable Locally)**
- **Evidence:** 13 images > 1 MB exist on disk (largest: `commercial.png` 1.93 MB, `apartments.png` 1.78 MB, `section-png-2.png` 1.69 MB, `section-png-3.png` 1.56 MB). PHP GD lacks WebP (`NO_GD_WEBP`), and `cwebp`/`ffmpeg`/`magick` are not installed locally.

### TECH-001 — Missing Local Image Assets (No Genuine Replacement on Disk)
- **Severity:** High | **Status:** **Open (Missing Asset Inventory)**
- `index.html` line 648 (`residential-interiors-1.png`) was **Resolved** using `assets/images/project-images/Residential Interiors/Ramadhar Apt/Foyer c2.webp`.
- `index.html` line 360 (`service-industrial.jpg`) is inside an HTML comment (`<!-- ... -->`) and is not rendered in the active DOM.
- Remaining genuinely missing assets (see Missing Asset Inventory below): `residential.png` (`index.html`), `about-banner.jpg` (`privacy-policy.html`, `terms-of-service.html`, `404.html`, `components/page-banner.html`), and 42 service-detail image references across `services/*.html`.

---

## 3. Missing Asset Inventory

| Referenced Path | Referencing File(s) | Status |
| :--- | :--- | :--- |
| `assets/images/hero/arkitech-bg.mp4` (exact lowercase) | `index.html` | Case mismatch (`Arkitech-bg.mp4` on disk, 235.25 MB) |
| `assets/images/projects/residential.png` | `index.html` (Mr. Paranthman, Tiruchengode) | Missing on disk; no genuine match found |
| `assets/images/services/service-industrial.jpg` | `index.html` (commented-out block) | Missing on disk (inactive comment) |
| `assets/images/about/about-banner.jpg` | `privacy-policy.html`, `terms-of-service.html`, `404.html`, `components/page-banner.html` | Missing on disk |
| `../assets/images/services/healthcare-*.jpg` (6 files) + `service-residential.jpg`, `service-commercial.jpg` | `services/healthcare.html` | Missing on disk |
| `../assets/images/services/residential-*.jpg` (6 files) + `service-healthcare.jpg`, `service-commercial.jpg`, `service-hospitality.jpg` | `services/residential.html` | Missing on disk |
| `../assets/images/services/commercial-*.jpg` (6 files) + `service-residential.jpg`, `service-hospitality.jpg`, `service-industrial.jpg` | `services/commercial.html` | Missing on disk |
| `../assets/images/services/hospitality-*.jpg` (6 files) + `service-residential.jpg`, `service-commercial.jpg` | `services/hospitality.html` | Missing on disk |
| `../assets/images/services/industrial-*.jpg` (6 files) + `service-commercial.jpg`, `service-healthcare.jpg` | `services/industrial.html` | Missing on disk |
| `../assets/images/services/institutional-*.jpg` (6 files) + `service-healthcare.jpg`, `service-commercial.jpg`, `service-industrial.jpg` | `services/institutional.html` | Missing on disk |

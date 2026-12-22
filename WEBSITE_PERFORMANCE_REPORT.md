# ARTECH DESIGN – WEBSITE PERFORMANCE REPORT

**Workspace:** `c:\xampp\htdocs\arkitect`  
**Audit Date:** 2026-12-22

---

## 1. Background Video Status (`assets/images/hero/Arkitech-bg.mp4`)

- **Current DOM Reference (`index.html`):** `<video class="hero-background-video" autoplay muted loop playsinline preload="metadata" aria-hidden="true">` pointing to `assets/images/hero/arkitech-bg.mp4`.
- **Current File on Disk:** `assets/images/hero/Arkitech-bg.mp4` (capital `A`).
  - **Size:** **235.25 MB** (`246,672,773` bytes) — reduced from the earlier 691.01 MB file, but still ~47x–115x too large for a hero background loop.
  - **Duration:** **636.04 seconds** (10m 36s)
  - **Resolution / Codec / Bitrate:** `1920x1080`, `avc1` (H.264), `3.10 Mbps`
- **Outstanding Asset Requirement:**
  1. Rename/provide lowercase `arkitech-bg.mp4` for Linux/Apache case-sensitivity compatibility.
  2. Replace with a **10–20 second** muted, H.264 (`-an -movflags +faststart`) looping clip targeting **2–5 MB**. (`ffmpeg` is not installed locally in this environment.)

---

## 2. Image Performance & > 1 MB Inventory

Local image encoding tools (`GD` WebP support, `cwebp`, `ffmpeg`, `magick`) are not available in this environment (`NO_GD_WEBP`), and package installation is prohibited without authorization. Below is the complete inventory of images > 1 MB recommended for WebP optimization (preserving originals):

| File Path | Size (MB) | Recommendation |
| :--- | :--- | :--- |
| `assets/images/projects/commercial.png` | 1.93 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/projects/apartments.png` | 1.78 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/section-png-2.png` | 1.69 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/section-png-3.png` | 1.56 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/projects/hospital-interiors-2.png` | 1.53 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/projects/hospital-interiors-4.png` | 1.53 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/project-images/Residence/Farm House final  Text.webp` | 1.53 MB | Re-compress WebP (`-q 78`, max width 1600px) |
| `assets/images/projects/hospital-interiors-3.png` | 1.45 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/projects/hospital-interiors-1.png` | 1.38 MB | Convert to WebP (`-q 82`), keep original PNG |
| `assets/images/project-images/Healthcare/Healthcare Interiors/Rela hospital Interiors/Phelebotomy waiting lobby.webp` | 1.23 MB | Re-compress WebP (`-q 78`, max width 1600px) |
| `assets/images/project-images/Small Apartments/view 2  text.webp` | 1.08 MB | Re-compress WebP (`-q 78`, max width 1600px) |
| `assets/images/project-images/Small Apartments/Kanathur1.webp` | 1.06 MB | Re-compress WebP (`-q 78`, max width 1600px) |
| `assets/images/project-images/Small Apartments/Abhimanyu Garden View 1.webp` | 1.05 MB | Re-compress WebP (`-q 78`, max width 1600px) |

- **Resolved Image Fix:** `index.html` line 648 (`residential-interiors-1.png`) updated to `assets/images/project-images/Residential Interiors/Ramadhar Apt/Foyer c2.webp` (261 KB).
- **Project Gallery Integrity:** All **221** image paths in `js/project-data.js` verified present on disk.

---

## 3. Before vs. After Comparison

| Metric | Before (Reported Baseline) | After (Current Verified Status) |
|---|---|---|
| Network requests | 893 | **UNVERIFIED** live (GSAP & Google Fonts requests eliminated statically across all 7 remaining pages) |
| Transferred data | ~2,237 MB | **UNVERIFIED** live (Video on disk reduced from 691 MB to 235.25 MB, still requires 2–5 MB 10–20s loop) |
| Page load time | ~22.42 s | **UNVERIFIED** live (Chrome DevTools MCP unavailable) |
| LCP | Not measured | **UNVERIFIED** (Target: <= 2.5 s) |
| INP | Not measured | **UNVERIFIED** (Target: <= 200 ms) |
| CLS | Not measured | **UNVERIFIED** (Target: <= 0.1; `width`/`height` added to all 12 marquee logos in `index.html`) |
| Console errors | GSAP / ScrollTrigger / Fonts errors | **UNVERIFIED** live; 0 JS syntax errors (`node -c`), GSAP & Fonts tags removed |
| Failed resources | GSAP, ScrollTrigger, Google Fonts, missing images | GSAP & Fonts removed; `Ramadhar Apt/Foyer c2.webp` fixed; missing service/banner assets & video case mismatch remain open |

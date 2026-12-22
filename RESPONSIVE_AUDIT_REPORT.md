# Responsive Audit Report

## 1. Project Overview

This report documents the responsive, accessibility, asset, navigation, and gallery audit performed on the Artech Design website. The existing design and functionality were preserved; no redesign or backend changes were made.

## 2. Pages Inspected

- Home: `index.html`
- About: `about.html`
- Services: `services.html`
- Projects: `projects.html`
- Contact: `contact.html`
- Privacy Policy: `privacy-policy.html`
- Terms of Service: `terms-of-service.html`
- 404: `404.html`
- Healthcare: `services/healthcare.html`
- Residential: `services/residential.html`
- Commercial: `services/commercial.html`
- Hospitality: `services/hospitality.html`
- Industrial: `services/industrial.html`
- Institutional: `services/institutional.html`

## 3. Viewports Tested

The available Playwright browser session exposed a current viewport of 929 CSS pixels and could not be resized by the browser tool during this audit.

Therefore:

- Verified: 929px browser viewport, including responsive 1080px navigation breakpoint behavior
- UNVERIFIED: 320px, 360px, 375px, 390px, 430px, 768px, 1024px, 1280px, 1440px, 1920px exact viewport renders

This limitation is not represented as successful testing.

## 4. Global Component Findings

### Navigation

- The shared navbar and drawer implementation uses the existing components.
- At the 929px browser viewport, desktop navigation is hidden and the hamburger is visible.
- Opening the drawer sets `aria-expanded="true"` and `aria-hidden="false"`.
- Closing the drawer restores `aria-expanded="false"` and removes body scroll locking.
- The drawer height is constrained below the 74px header.
- The active-page and desktop dropdown logic is preserved.

### Footer

- Shared footer markup remains in use.
- No footer horizontal overflow was observed on the pages tested at 929px.
- Footer legal, service, navigation, phone, email, and address links retain the existing markup.

## 5. Page-wise Responsive Issues

| Page | Mobile | Tablet | Desktop | Status |
|---|---|---|---|---|
| Home | UNVERIFIED exact widths; 929px browser checked | UNVERIFIED exact widths | UNVERIFIED exact widths | PARTIAL |
| About | UNVERIFIED exact widths; 929px browser checked | UNVERIFIED exact widths | UNVERIFIED exact widths | PARTIAL |
| Services | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Projects | UNVERIFIED exact widths; 929px browser checked | UNVERIFIED exact widths | UNVERIFIED exact widths | PARTIAL |
| Contact | UNVERIFIED exact widths; 929px browser checked | UNVERIFIED exact widths | UNVERIFIED exact widths | PARTIAL |
| Privacy Policy | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Terms of Service | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| 404 | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Healthcare | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Residential | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Commercial | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Hospitality | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Industrial | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |
| Institutional | UNVERIFIED | UNVERIFIED | UNVERIFIED | UNVERIFIED |

## 6. CSS Conflicts Identified

- All media queries in the project remain centrally placed in `css/responsive.css`.
- The prohibited `#BCCED2` colour was not found in the audited project files.
- The existing stylesheet loading architecture is largely preserved.
- No duplicate CSS rules or conflicting breakpoint rules were introduced by this audit.

## 7. Horizontal Overflow Findings

Verified at the 929px browser viewport:

- Home: document scroll width matches the 914px client width.
- About: document scroll width matches the 914px client width.
- Projects: document and client widths both 929px after gallery interaction.
- Contact: document scroll width matches the 914px client width.

No horizontal document overflow was observed on the four browser-verified pages.

## 8. Image Responsiveness Findings

### Confirmed issue

The home-page logo marquee used `/assets/...` paths. These paths resolved outside `/arkitect/` on the local XAMPP installation and returned 404 responses.

### Fix

The twelve marquee image references in `index.html` now use `assets/images/logo/company-logo.png`, consistent with the local project base.

### Confirmed issue

The projects page banner referenced `assets/images/projects/projects-banner` without the `.jpg` file extension, although the actual asset is `projects-banner.jpg`.

### Fix

The page banner and social image metadata now reference `projects-banner.jpg`.

### Confirmed issue

The About page values section used a root-relative background URL.

### Fix

Its background image now uses `../../assets/images/section-png-3.png`, relative to `css/pages/about.css`.

## 9. Navigation Findings

Verified:

- 929px viewport switches to hamburger navigation.
- Drawer opening and closing work.
- Body scroll locking activates and clears.
- Mobile drawer remains below the header.
- Existing active-page detection remains in place.
- Existing desktop dropdown, Escape-key, arrow-key, and outside-click behavior was not modified.

Unverified:

- Exact 320px, 360px, 375px, 390px, 430px, 768px, 1024px, 1280px, 1440px, and 1920px screenshots.
- Visual drawer overflow at the minimum 320px height.

## 10. Accessibility Findings

Existing focus-visible, semantic navigation, form markup, alt attributes, and reduced-motion styles were inspected and preserved.

The following mobile carousel controls were increased to 44px targets in `css/responsive.css`:

- Hero carousel arrows
- Featured-project carousel navigation
- Featured-project circular action buttons
- Lightbox close control

Exact contrast and keyboard screen-reader testing remains UNVERIFIED in the browser.

## 11. Performance Findings

- Existing native lazy-loading attributes and skeleton loading behavior were preserved.
- No images were replaced or deleted.
- No frameworks or build tools were introduced.
- One broken project banner asset reference was corrected.
- No external dependency or package was added.

## 12. Files Modified

- `index.html`
- `css/pages/about.css`
- `css/responsive.css`
- `projects.html`

## 13. Fixes Implemented

- Replaced root-relative logo marquee image paths with project-relative paths.
- Corrected the projects banner image extension.
- Corrected projects page Open Graph and Twitter image metadata.
- Corrected the About values-section background image path.
- Increased undersized mobile carousel and lightbox controls to 44px.

## 14. Before/after Testing Results

### Before

- Home logo marquee returned 404 responses for `/assets/images/logo/company-logo.png`.
- Projects page banner referenced a missing extensionless image.
- About page values background used a root-relative URL.
- Verified mobile controls included 32px, 42px, and 40px action targets in some responsive states.

### After

- Cache-busted Home reload returned no broken images.
- Projects gallery displayed 12 cards on the first page and `Showing 1–12 of 221 projects`.
- Residential filtering reset to page 1 and reported `Showing 1–12 of 66 projects`.
- Lightbox opened, Next and Previous navigation changed the displayed project title, and Close worked.
- No horizontal document overflow was found on verified pages.
- Mobile drawer opened and closed with correct ARIA and body-scroll state.

## 15. Remaining Issues

- Exact target viewport widths could not be exercised because the Playwright resize capability was unavailable.
- Other pages were not browser-verified in this audit.
- Potential missing image assets outside the pages and paths verified here remain UNVERIFIED.
- No exact WCAG contrast or screen-reader audit was completed.

## 16. Unverified Test Cases

The following test cases are explicitly UNVERIFIED:

- 320px, 360px, 375px, 390px, 430px, 768px, 1024px, 1280px, 1440px, and 1920px screenshot checks.
- All exact widths for every of the 14 pages.
- Privacy Policy and Terms of Service at each required viewport.
- 404 page at each required viewport.
- All six service detail pages at each required viewport.
- Services overview at each required viewport.
- Full cross-browser testing.
- Exact focus-trap and screen-reader behavior on all pages.
- Lighthouse/CLS and full image-size audit.

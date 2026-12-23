# ARTECH DESIGN – SECURITY AUDIT REPORT

**Workspace:** `c:\xampp\htdocs\arkitect`  
**Audit Date:** 2026-12-22

---

## 1. Existing Security Controls (Verified in Code)

- **`.htaccess` & `backend/.htaccess`:**
  - Enforces HTTPS and canonical apex host (`https://arkitect.in`) in production while leaving `localhost` untouched.
  - Blocks `.git`, `.svn`, `.hg`, `scratch/`, dotfiles (`^\.(env|git|htaccess|...)`), and all `/backend/` paths except `api/contact.php` and `api/contact-submit.php`.
  - Disables directory indexing (`Options -Indexes`) and sets `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, and `Referrer-Policy: strict-origin-when-cross-origin`.
- **PHP Backend (`backend/`):**
  - All 16 non-vendor PHP files pass `php -l` with zero syntax errors.
  - `backend/config/database.php` uses PDO prepared statements (`ATTR_EMULATE_PREPARES => false`).
  - `backend/config/bootstrap.php` enforces `display_errors = 0` and `display_startup_errors = 0`, logging privately to `backend/logs/php_errors.log`.
  - `backend/api/contact.php` enforces `POST`, honeypot check, server-side validation, reCAPTCHA v3 verification, CRLF email header injection defense, and spreadsheet formula injection defense.

---

## 2. Open Security Findings & Hardening Gaps

### SEC-001 — Missing CSRF Protection on Contact API
- **Status:** **Open (Unchanged)**
- **Files:** `backend/api/contact.php`, `backend/api/contact-submit.php`
- **Evidence:** Neither endpoint validates a CSRF token or enforces an `Origin` / `Referer` allowlist.
- **Recommendation:** Add `Origin`/`Referer` validation (for `https://arkitect.in` and configured local dev hosts) or a double-submit/session CSRF token alongside reCAPTCHA v3.

### SEC-002 — Rate Limiter Fail-Open Behaviour Without Logging
- **Status:** **Open (Unchanged)**
- **File:** `backend/utils/RateLimiter.php` (lines 40–43)
- **Evidence:** When `@fopen($filePath, 'c+')` fails, `RateLimiter::check()` returns `['allowed' => true, 'retry_after' => 0, 'remaining' => $maxRequests]`. Despite the inline comment `// Fail open if file system cannot open storage, but log error`, no logging call is executed.
- **Recommendation:** Log filesystem failures via `arkitect_app_log('SECURITY', ...)` or `error_log()`, and evaluate failing closed or alerting on persistent storage errors.

### SEC-003 — Missing `Content-Security-Policy` (CSP) Header
- **Status:** **Open (Unchanged)**
- **File:** `.htaccess`
- **Evidence:** `<IfModule mod_headers.c>` does not define a `Content-Security-Policy` header.
- **Recommendation:** Deploy a compatible CSP in report-only mode first, allowing `'self'`, `frame-src https://www.google.com/maps/` (required by `contact.html`), and reCAPTCHA v3 endpoints (`https://www.google.com/recaptcha/`, `https://www.gstatic.com/recaptcha/`) if enabled.

### SEC-004 — Missing `Permissions-Policy` Header
- **Status:** **Open (Unchanged)**
- **File:** `.htaccess`
- **Evidence:** No `Permissions-Policy` header is set.
- **Recommendation:** Add `Header always set Permissions-Policy "camera=(), microphone=(), geolocation=()"`.

### SEC-005 — Unbounded Plaintext PII Retention in `enquiries.log`
- **Status:** **Open (Unchanged)**
- **File:** `backend/api/contact.php` (lines 144–160)
- **Evidence:** Each submission appends full plaintext PII (`ip`, `full_name`, `email`, `phone`, `company`, `service`, `location`) to `backend/logs/enquiries.log` with no rotation, TTL purge, or masking.
- **Recommendation:** Implement automated log rotation/retention limits (e.g., 30–90 days) or mask PII fields in flat-file logs since leads are already stored in MySQL (`enquiries` table).


### SEC-006 — Credential Security, reCAPTCHA v3 & Private File Access Audit (2026-12-23)
- **Frontend & API Responses:** Zero secret keys (`RECAPTCHA_V3_SECRET_KEY`, `MAIL_PASSWORD`, `DB_PASSWORD`), SQL errors, stack traces, or server paths exposed in `contact.html`, `js/contact.js`, CSS, or `backend/api/contact.php` JSON responses.
- **reCAPTCHA v3 Key Pairing & Fail-Closed:** Public `RECAPTCHA_V3_SITE_KEY` in `contact.html` matches `.env` (`SITE_KEY_MATCH=yes`, `SECRET_KEY_SET=yes`); `RECAPTCHA_V3_SECRET_KEY` remains exclusively in `.env`; `RecaptchaService::verify()` fails closed in `APP_ENV=production` (`PROD_FAIL_CLOSED=yes`) while preserving the `APP_ENV=development` bypass.
- **Apache Private File Blocking (`http://localhost/arkitect`):** Verified `HTTP 403 Forbidden` on `/.env`, `/.env.example`, `/backend/config/bootstrap.php`, `/backend/logs/app.log`, `/backend/logs/enquiries.log`, and `/backend/utils/Security.php`.
- **Git History / `.env.example` Finding:** Local `.env.example` was sanitized to placeholders, but `git grep` flagged a previously committed SMTP password in `HEAD` (`.env.example:31`). Commit/push the sanitized `.env.example` and rotate any previously committed credential.

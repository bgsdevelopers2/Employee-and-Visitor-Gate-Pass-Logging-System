# Employee and Visitor Gate Pass Logging System

A PHP 8.2 web application for recording and managing employee and visitor entry/exit gate passes, backed by **Cloudflare D1 (SQLite)** over REST API and ready for deployment on **Render (Docker)**.

## Features

- **Public Gate Pass Kiosk (`/`)**:
  - Employee Check-In / Check-Out by Employee Code (`YYYY-NNNN`)
  - Visitor Check-In / Check-Out with Name, Contact #, Address, and Purpose
  - Live clock, responsive AdminLTE UI, and instant SweetAlert2 feedback
- **Admin & Staff Portal (`/admin/`)**:
  - Real-time dashboard counts (active departments, designations, employees, today's logs, users)
  - Employee CRUD with photo upload (validated & re-encoded via GD) and printable detail view
  - Filterable & printable Employee Logs and Visitor Logs with date-range filtering
  - **Admin-only Maintenance**: Departments CRUD, Designations CRUD, System Users CRUD, and System Settings (name, short name, logo, cover image)
  - Role-based access control enforced server-side on every page and AJAX endpoint
- **Security**:
  - Parameterized `?` queries for Cloudflare D1 (`includes/D1Client.php`) with atomic `batch()`
  - Bcrypt password hashing (`password_hash()` / `password_verify()`)
  - CSRF token protection on state-changing AJAX endpoints
  - Strict allowlist routing for `?page=` (no LFI)
  - HTML output escaping via `e()` (`htmlspecialchars`)
  - Hardened session cookies (`HttpOnly`, `SameSite=Lax`, proxy-aware `Secure`)
  - `.htaccess` blocks direct access to `.env`, `schema.sql`, `includes/`, and deployment configs
- **Health Check (`/health.php`)**:
  - Pings Cloudflare D1 and returns HTTP 200 JSON: `{"status":"ok","database":"connected"}`

## Project Structure

```text
├── admin/                  # Admin & Staff portal (dashboard, employees, reports, maintenance, users, settings)
├── classes/                # DBConnection, D1-backed Login, Master, SystemSettings, Users
├── dist/                   # AdminLTE CSS/JS and fallback image
├── inc/                    # Public kiosk header
├── includes/
│   ├── D1Client.php        # Cloudflare D1 REST API client (cURL + TLS stream fallback, batch(), ping())
│   ├── env.php             # .env loader (supports CF_* and CLOUDFLARE_* without overwriting env vars)
│   └── security.php        # Session, CSRF, auth/role guards, XSS escaping, upload validation
├── plugins/                # Bundled frontend assets (jQuery, Bootstrap, DataTables, Select2, FontAwesome, SweetAlert2)
├── uploads/                # Logos, covers, user & employee avatars
├── .dockerignore
├── .env.example
├── .gitignore
├── .htaccess
├── Dockerfile              # php:8.2-apache with GD, mod_rewrite, mod_headers, dynamic $PORT binding
├── config.php              # Application bootstrap
├── health.php              # Render health check endpoint
├── index.php               # Public gate pass kiosk
├── initialize.php          # Proxy-aware dynamic base_url / base_app
├── render.yaml             # Render Docker service blueprint
└── schema.sql              # Cloudflare D1 (SQLite) schema & seed data
```

## Default Seeded Credentials

Change these passwords after first login in production.

| Role          | Username | Password    |
|---------------|----------|-------------|
| Administrator | `admin`  | `admin123`  |
| Administrator | `cblake` | `cblake123` |
| Staff         | `jsmith` | `jsmith123` |

Sample active employee codes for testing the public kiosk:
- `2026-0001` — Smith, Johnny D (IT Department)
- `2026-0002` — Blake, Claire C (HR Department)

## Environment Variables

Copy `.env.example` to `.env` for local development (never commit `.env`):

```env
CF_ACCOUNT_ID=your_cloudflare_account_id
CF_API_TOKEN=your_cloudflare_api_token
CF_D1_DATABASE_ID=your_cloudflare_d1_database_id
APP_TIMEZONE=Asia/Kolkata
APP_ENV=production
```

Both `CF_*` and `CLOUDFLARE_*` prefixes are supported (`CLOUDFLARE_ACCOUNT_ID`, `CLOUDFLARE_API_TOKEN`, `CLOUDFLARE_D1_DATABASE_ID`).

## Database Setup (Cloudflare D1)

Import `schema.sql` into your Cloudflare D1 database (via Wrangler CLI, Cloudflare Dashboard SQL Console, or the D1 REST API):

```bash
npx wrangler d1 execute <YOUR_DATABASE_NAME> --remote --file=schema.sql
```

`schema.sql` does not include `BEGIN TRANSACTION` / `COMMIT` because Cloudflare D1 manages transactions automatically. All `INSERT` statements use `INSERT OR IGNORE`, so re-running is safe.

## Local Development

Requires PHP 7.4+ (PHP 8.2 recommended) with `curl`, `gd`, `fileinfo`, and `json` extensions:

```bash
cp .env.example .env
# Fill in your Cloudflare D1 credentials in .env
php -S 127.0.0.1:8080
```

- Public Kiosk: `http://127.0.0.1:8080/`
- Admin Login: `http://127.0.0.1:8080/admin/login.php`
- Health Check: `http://127.0.0.1:8080/health.php`

## Deploying to Render (Docker)

1. Push this repository to GitHub.
2. In Render, create a new **Web Service** (or Blueprint using `render.yaml`) connected to your repository.
3. Choose **Docker** runtime and set Health Check Path to `/health.php`.
4. Under **Environment**, click **Add from .env** and provide:
   - `CF_ACCOUNT_ID`
   - `CF_API_TOKEN`
   - `CF_D1_DATABASE_ID`
   - `APP_ENV=production`
   - `APP_TIMEZONE=Asia/Kolkata`
5. Deploy and verify `/health.php` returns `{"status":"ok","database":"connected"}`.

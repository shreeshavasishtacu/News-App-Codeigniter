# NewsTech — CodeIgniter 4 MVC, REST API & jQuery Final Project (ECS303)

**ECS303: Web Technologies** — Final News App built with CodeIgniter 4, MySQL, Bootstrap 5, custom CSS3, jQuery 3 AJAX, and a versioned `/api/v1` REST API.

## Features
- **MVC Web App:** Clean routes, shared Bootstrap 5 + custom CSS3 layout (`public/assets/css/style.css`), Query Builder pagination, slug-based articles, category filtering, and search.
- **Four Roles & Workflows:**
  - `reader`: Browse published news and submit moderated comments.
  - `reporter`: Create draft articles and edit/delete **only their own** articles (IDOR protection).
  - `editor`: Edit any article, publish/unpublish (`draft` ↔ `published`), manage categories, and moderate comments (`approved` / `rejected`).
  - `admin`: Full editorial access plus user role management (`/admin/users`).
- **Security Controls:** Global CSRF filter on web routes, `esc()` output escaping, `password_hash` / `password_verify`, session regeneration, route filters (`auth`, `role`, `apiauth`), and MIME/size-validated image uploads.
- **Versioned REST API (`/api/v1`):** JSON responses, HTTP status codes (`200`, `201`, `401`, `403`, `404`, `422`), SHA-256 hashed Bearer token auth, CORS filter, and Postman collection (`docs/NewsTech_API.postman_collection.json`).
- **jQuery AJAX Client (`/live-feed`):** Category tabs, debounced live search, "Load more" pagination, "Quick preview" toggle, loading/empty/error states, and Bearer token API console (`public/assets/js/app.js`).

## Setup
1. Copy `.env.example` to `.env` (already configured for local XAMPP MySQL `newstech_ci4`) and create the database:
   ```sql
   CREATE DATABASE IF NOT EXISTS newstech_ci4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Install dependencies (if not already present):
   ```bash
   composer install
   ```
3. Run migrations and seed sample data:
   ```bash
   php spark migrate
   php spark db:seed NewsSeeder
   ```
4. Start the local server:
   ```bash
   php spark serve
   ```
   Open `http://127.0.0.1:8080`.

## Demo Credentials (All 4 Roles)
- **Admin:** `admin@newstech.local` / `Admin@123`
- **Editor:** `editor@newstech.local` / `Editor@123`
- **Reporter:** `reporter@newstech.local` / `Reporter@123`
- **Reader:** `reader@newstech.local` / `Reader@123`

## Testing & Deliverables
- Run PHPUnit suite:
  ```bash
  vendor/bin/phpunit
  ```
- Postman Collection: [docs/NewsTech_API.postman_collection.json](docs/NewsTech_API.postman_collection.json)
- Security Checklist: [docs/SECURITY_CHECKLIST.md](docs/SECURITY_CHECKLIST.md)
- Build Comparison Report: [docs/COMPARISON_REPORT.md](docs/COMPARISON_REPORT.md)

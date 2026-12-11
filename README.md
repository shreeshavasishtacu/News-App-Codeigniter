# Tech News — CodeIgniter 4 MVC (ECS303)

News website redeveloped in **CodeIgniter 4** for **ECS303: Web Technologies** (Sessions 10–12: MVC, Models, Migrations, Validation, File Uploads, Authentication, Roles, and Security).

## Features
- **MVC Architecture:** Clean routes (`app/Config/Routes.php`), 3 focused controllers (`HomeController`, `AuthController`, `AdminController`), 4 models (`UserModel`, `CategoryModel`, `ArticleModel`, `CommentModel`), and a shared layout (`app/Views/layouts/main.php`).
- **Styling:** Bootstrap 5 (CDN) + simple serif theme in `public/assets/css/style.css` with no inline CSS or inline JS in views.
- **Public Reader Pages:** Latest published articles with pagination, category pages, keyword search (`LIKE` via Query Builder), slug-based article view, and reader comments.
- **Four Roles & Editorial Workflow:**
  - `reader`: Browse published news and submit comments (queued as `pending`).
  - `reporter`: Create `draft` articles and edit/delete **only their own** articles (IDOR protection returns `403`).
  - `editor`: Edit any article, publish/unpublish (`draft` ↔ `published`), add/rename/delete categories, and moderate comments (`approved` / `rejected`).
  - `admin`: Full editorial access plus user role management (`/admin/users`).
- **Image Cleanup & Security:** Global `csrf` filter, `secureheaders`, `esc()` output escaping, `password_hash` / `password_verify`, `session()->regenerate(true)`, MIME/size-validated uploads, and automatic cleanup of unused images when deleting or replacing articles.

## Setup
1. Copy `.env.example` to `.env` (configured for local XAMPP MySQL `newstech_ci4`) and create the database:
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

## Testing & Security Docs
- Run PHPUnit suite:
  ```bash
  vendor/bin/phpunit --no-coverage
  ```
- Security Checklist: [docs/SECURITY_CHECKLIST.md](docs/SECURITY_CHECKLIST.md)

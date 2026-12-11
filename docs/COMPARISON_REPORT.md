# Build Comparison Report — Plain PHP vs. CodeIgniter 4 MVC vs. REST API + jQuery

**Course:** ECS303 — Web Technologies  
**Product:** NewsTech News Application

## 1. Plain PHP & MySQL Build (`newstech-php-midsem`)
- **Architecture:** Page-per-URL procedural PHP scripts (`index.php`, `category.php`, `article.php`, `admin/index.php`) sharing `config/db.php` and `includes/` partials.
- **Strengths:** Minimal setup, direct visibility into HTTP request handling, PDO prepared statements, and server-side HTML rendering.
- **Limitations:** Repeated bootstrap/auth boilerplate across scripts, manual CSRF/validation wiring per file, no centralized router, and tightly coupled HTML/SQL presentation.

## 2. CodeIgniter 4 MVC Build (`newstech-ci4-final`)
- **Architecture:** Front controller (`public/index.php`) -> `Routes.php` -> Filters (`csrf`, `auth`, `role`) -> Controllers -> Models/Query Builder -> Views/Layouts.
- **Improvements over Plain PHP:**
  - Centralized clean routing and route groups (`/admin/*`).
  - Reusable database schema evolution via Migrations & Seeders (`spark migrate`, `spark db:seed`).
  - Built-in validation, flash sessions, pagination, file upload safety, and global CSRF + SecureHeaders filters.
  - Fine-grained 4-role RBAC (`reader`, `reporter`, `editor`, `admin`) with IDOR ownership enforcement and editorial draft-to-publish + comment moderation workflows.

## 3. Versioned REST API + jQuery AJAX Client (`/api/v1` + `/live-feed`)
- **Architecture:** Stateless JSON endpoints (`ResourceController`) protected by SHA-256 hashed Bearer tokens (`ApiAuthFilter`), consumed dynamically by jQuery AJAX (`$.ajax`) and styled with a custom CSS3 theme (CSS variables, Flexbox, CSS Grid, responsive media queries).
- **Trade-offs & Gains:**
  - **Gains:** Decouples backend business rules from the UI so web, mobile, or Postman clients share one `/api/v1` contract; enables partial updates (live search, category tabs, load-more pagination) without full page reloads.
  - **Costs:** Requires managing CORS, stateless token lifecycle/revocation, consistent HTTP status codes (`200`, `201`, `401`, `403`, `422`), and both client-side and server-side error handling.

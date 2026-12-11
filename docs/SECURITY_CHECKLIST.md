# NewsTech Security Checklist (ECS303 — CodeIgniter 4 MVC)

| Control | Implementation | Status |
|---|---|---|
| **SQL Injection Prevention** | All database queries use CodeIgniter 4 Models & Query Builder bound parameters. | Verified |
| **Cross-Site Scripting (XSS)** | All dynamic output in views is escaped via `esc(...)`. | Verified |
| **CSRF Protection** | Global `csrf` filter enabled in `app/Config/Filters.php` for all POST forms. | Verified |
| **Password Storage** | Passwords hashed with `password_hash(..., PASSWORD_DEFAULT)` and verified via `password_verify()`. | Verified |
| **Session Security** | `session()->regenerate(true)` on login; session destroyed on logout; `secureheaders` after-filter enabled. | Verified |
| **Authentication & RBAC** | `AuthFilter` and `RoleFilter` protect `/admin/*` and comment submission across 4 roles (`reader`, `reporter`, `editor`, `admin`). | Verified |
| **IDOR Prevention** | `AdminController` verifies `author_id === user_id` before allowing `reporter` edits or deletes, returning `403`. | Verified |
| **File Upload Safety** | Image uploads validate `uploaded`, `max_size[image,2048]`, `is_image`, and `mime_in` (`jpg/jpeg/png/webp`), storing random filenames under `public/uploads/`. | Verified |
| **Environment Secrets** | `.env` is excluded via `.gitignore`; `.env.example` provides non-secret template defaults. | Verified |

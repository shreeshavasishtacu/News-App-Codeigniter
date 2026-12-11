# NewsTech Security Checklist (ECS303)

| Control | Implementation in CodeIgniter 4 Build | Status |
|---|---|---|
| **SQL Injection Prevention** | All database queries use CodeIgniter 4 Models & Query Builder bound parameters (no raw string concatenation). | Verified |
| **Cross-Site Scripting (XSS)** | All dynamic output in views is escaped via `esc(...)`; jQuery DOM rendering escapes via `$('<div>').text(...).html()`. | Verified |
| **CSRF Protection** | Global `csrf` filter enabled in `app/Config/Filters.php` for all web POST forms (exempting stateless `/api/*` token routes). | Verified |
| **Password Storage** | Passwords hashed with `password_hash(..., PASSWORD_DEFAULT)` and verified via `password_verify()`. | Verified |
| **Session Security** | `session()->regenerate(true)` on login; session destroyed on logout; `secureheaders` after-filter enabled. | Verified |
| **Authentication & RBAC** | `AuthFilter` and `RoleFilter` protect `/admin/*` across 4 roles (`reader`, `reporter`, `editor`, `admin`). | Verified |
| **IDOR Prevention** | `Admin\ArticleController` and `Api\V1\ArticleController` verify `author_id === user_id` before allowing `reporter` edits or deletes, returning `403`. | Verified |
| **Stateless API Auth** | `/api/v1` uses random 256-bit Bearer tokens stored as SHA-256 hashes in `api_tokens` with expiry and revocation. | Verified |
| **File Upload Safety** | Image uploads validate `uploaded`, `max_size[image,2048]`, `is_image`, and `mime_in` (`jpg/jpeg/png/webp`), storing randomized filenames under `public/uploads/`. | Verified |
| **Environment Secrets** | `.env` is excluded via `.gitignore`; `.env.example` provides non-secret template defaults. | Verified |

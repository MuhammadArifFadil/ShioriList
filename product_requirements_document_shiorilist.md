# Product Requirements Document (PRD): ShioriList

## 1. Project Overview
- **Project Name:** ShioriList
- **Domain & Purpose:** Web-based personal tracker for Anime watchlists and Comic (Manga/Manhwa/Manhua) reading lists, integrated with MyAnimeList catalog metadata via Jikan REST API v4.
- **Target Use Case:** Full-stack web development portfolio showcasing Role-Based Access Control (RBAC), third-party REST API integration, relational database normalization, and secure deployment.
- **Tech Stack:**
  - **Backend Framework:** Laravel 11 / 12 (PHP 8.2+)
  - **Frontend Templating & Styling:** Laravel Blade + Tailwind CSS (via CDN or Vite) + Alpine.js (for lightweight modal/tab interactions)
  - **Database:** MySQL (`db_shiorilist` via XAMPP for local development)
  - **External API:** Jikan REST API v4 (`https://api.jikan.moe/v4`)
  - **Deployment Target:** Wasmer.io (Laravel + Managed MySQL)

---

## 2. Architecture & System Rules for AI Implementation
1. **Strict Separation of Media Entities:** Do NOT merge Anime and Comics into a single polymorphic table. Maintain separate master tables (`animes`, `comics`) and separate user tracking tables (`anime_logs`, `comic_logs`).
2. **Local Caching Pattern (API-to-DB):** Never query Jikan API on public/user index pages. Jikan API is only called during search/import actions; selected items are persisted into local MySQL tables (`animes` or `comics`) keyed by unique `mal_id`.
3. **Security & Private Files Enforcement:**
   - Never commit `.env`, database dumps (`*.sql`, `*.sqlite`), keys, or log files.
   - Ensure `.gitignore` blocks all sensitive environment and backup files.
   - Use Laravel Eloquent / Query Builder parameterized queries and CSRF protection on all forms.

---

## 3. User Roles & Access Control (RBAC)

### 3.1. Roles (`users.role` ENUM: `'admin'`, `'user'`)
- **Admin (`role = 'admin'`):**
  - Redirected to `/admin/dashboard` upon login.
  - Full CRUD access to `/admin/animes` and `/admin/comics`.
  - Can search Jikan API (`/v4/anime` and `/v4/manga`) and import records directly into local MySQL master tables.
  - Blocked from user personal log routes or allowed only via standard user view if needed (keep admin focused on `/admin/*`).
- **User (`role = 'user'`):**
  - Redirected to `/my-animes` upon login.
  - Full CRUD access to personal `/my-animes` (`anime_logs`) and `/my-comics` (`comic_logs`).
  - Strictly blocked from `/admin/*` via custom `AdminMiddleware` (returns HTTP `403 Forbidden`).
- **Portfolio Quick-Demo Login (Guest on `/login`):**
  - Include two one-click demo login buttons on the login page (`Login as Demo Admin` and `Login as Demo User`) wired to seeded demo accounts (`admin@shiorilist.test` and `user@shiorilist.test`) for effortless portfolio evaluation.

---

## 4. Database Schema (`db_shiorilist`)

### 4.1. `users`
| Column | Type | Constraints |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, Auto Increment |
| `name` | `VARCHAR(100)` | Not Null |
| `email` | `VARCHAR(150)` | Not Null, Unique |
| `password` | `VARCHAR(255)` | Not Null (Hashed) |
| `role` | `ENUM('admin', 'user')` | Default `'user'` |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |

### 4.2. `animes` (Master Anime Catalog)
| Column | Type | Constraints |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, Auto Increment |
| `mal_id` | `INT UNSIGNED` | Not Null, Unique |
| `title` | `VARCHAR(255)` | Not Null |
| `image_url` | `VARCHAR(500)` | Nullable |
| `total_episodes` | `INT UNSIGNED` | Nullable |
| `studio` | `VARCHAR(150)` | Nullable |
| `score_mal` | `DECIMAL(3,2)` | Nullable |
| `synopsis` | `TEXT` | Nullable |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |

### 4.3. `comics` (Master Comic Catalog)
| Column | Type | Constraints |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, Auto Increment |
| `mal_id` | `INT UNSIGNED` | Not Null, Unique |
| `type` | `ENUM('Manga', 'Manhwa', 'Manhua', 'One-shot', 'Novel')` | Default `'Manga'` |
| `title` | `VARCHAR(255)` | Not Null |
| `image_url` | `VARCHAR(500)` | Nullable |
| `total_chapters` | `INT UNSIGNED` | Nullable |
| `total_volumes` | `INT UNSIGNED` | Nullable |
| `author` | `VARCHAR(150)` | Nullable |
| `score_mal` | `DECIMAL(3,2)` | Nullable |
| `synopsis` | `TEXT` | Nullable |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |

### 4.4. `anime_logs` (User Watchlist Records)
| Column | Type | Constraints |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, Auto Increment |
| `user_id` | `BIGINT UNSIGNED` | FK -> `users.id` (`ON DELETE CASCADE`) |
| `anime_id` | `BIGINT UNSIGNED` | FK -> `animes.id` (`ON DELETE CASCADE`) |
| `status` | `ENUM('watching', 'completed', 'plan_to_watch', 'dropped')` | Default `'plan_to_watch'` |
| `current_episode` | `INT UNSIGNED` | Default `0` |
| `personal_rating` | `TINYINT UNSIGNED` | Nullable (Range: 1–10) |
| `review_notes` | `TEXT` | Nullable |
| `completed_at` | `DATE` | Nullable |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |
| *Unique Index* | `(user_id, anime_id)` | Prevent duplicate anime entries per user |

### 4.5. `comic_logs` (User Reading List Records)
| Column | Type | Constraints |
| :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, Auto Increment |
| `user_id` | `BIGINT UNSIGNED` | FK -> `users.id` (`ON DELETE CASCADE`) |
| `comic_id` | `BIGINT UNSIGNED` | FK -> `comics.id` (`ON DELETE CASCADE`) |
| `status` | `ENUM('reading', 'completed', 'plan_to_read', 'dropped')` | Default `'plan_to_read'` |
| `current_chapter` | `INT UNSIGNED` | Default `0` |
| `current_volume` | `INT UNSIGNED` | Default `0` |
| `personal_rating` | `TINYINT UNSIGNED` | Nullable (Range: 1–10) |
| `review_notes` | `TEXT` | Nullable |
| `completed_at` | `DATE` | Nullable |
| `created_at` / `updated_at` | `TIMESTAMP` | Nullable |
| *Unique Index* | `(user_id, comic_id)` | Prevent duplicate comic entries per user |

---

## 5. Functional Specifications

### 5.1. Admin Panel (`/admin/*`)
1. **Dashboard (`/admin/dashboard`):**
   - Summary KPI cards: Total Master Animes, Total Master Comics, Total Registered Users.
2. **Manage Master Animes (`/admin/animes`):**
   - **Jikan Import Widget:** Search bar hitting `GET https://api.jikan.moe/v4/anime?q={query}&limit=8`. Displays preview cards with a one-click `Import to DB` button (`POST /admin/animes/import`) using `Anime::updateOrCreate(['mal_id' => ...])`.
   - **Master Table:** Paginated/searchable table listing saved animes with actions: `Add Manual`, `Edit`, and `Delete`.
3. **Manage Master Comics (`/admin/comics`):**
   - **Jikan Import Widget:** Search bar hitting `GET https://api.jikan.moe/v4/manga?q={query}&limit=8`. Displays preview cards with a one-click `Import to DB` button (`POST /admin/comics/import`) using `Comic::updateOrCreate(['mal_id' => ...])`.
   - **Master Table:** Paginated/searchable table listing saved comics (showing type badge, chapters, volumes, author) with actions: `Add Manual`, `Edit`, and `Delete`.

### 5.2. User Workspace (`/my-animes` & `/my-comics`)
1. **My Anime List (`/my-animes`):**
   - Status filter tabs (`All`, `Watching`, `Completed`, `Plan to Watch`, `Dropped`) with item counters.
   - Responsive card grid showing cover image, title, status badge, progress bar (`current_episode / total_episodes`), personal rating (`X/10`), and review snippet.
   - **Quick Increment (`PATCH /my-animes/{animeLog}/increment`):** `+1 Ep` button directly on each card. If `total_episodes` is set and `current_episode >= total_episodes`, automatically set `status = 'completed'` and `completed_at = today()`.
   - **Add/Edit Modal:** Select from existing `animes` catalog, set `status`, `current_episode`, `personal_rating` (1–10), and `review_notes`.
2. **My Comic List (`/my-comics`):**
   - Status filter tabs (`All`, `Reading`, `Completed`, `Plan to Read`, `Dropped`) + Comic Type badge (`Manga`, `Manhwa`, `Manhua`).
   - Responsive card grid showing cover image, title, chapter/volume progress (`Ch. X / Y`), personal rating, and notes.
   - **Quick Increment (`PATCH /my-comics/{comicLog}/increment`):** `+1 Ch` button directly on each card. Auto-completes when `current_chapter >= total_chapters` (if `total_chapters` is not null).

---

## 6. External API Integration (`App\Services\JikanService`)
- **Base URL:** `https://api.jikan.moe/v4`
- **HTTP Client:** Laravel `Http::timeout(10)->retry(2, 500)`
- **Field Mapping:**
  - **Anime (`GET /anime`):**
    - `mal_id` <- `data.mal_id`
    - `title` <- `data.title`
    - `image_url` <- `data.images.jpg.large_image_url`
    - `total_episodes` <- `data.episodes`
    - `studio` <- `data.studios[0].name ?? null`
    - `score_mal` <- `data.score`
    - `synopsis` <- `data.synopsis`
  - **Comic (`GET /manga`):**
    - `mal_id` <- `data.mal_id`
    - `type` <- Map `data.type` (`Manga`, `Manhwa`, `Manhua`, `One-shot`, `Novel`; fallback `'Manga'`)
    - `title` <- `data.title`
    - `image_url` <- `data.images.jpg.large_image_url`
    - `total_chapters` <- `data.chapters`
    - `total_volumes` <- `data.volumes`
    - `author` <- `data.authors[0].name ?? null`
    - `score_mal` <- `data.score`
    - `synopsis` <- `data.synopsis`

---

## 7. Security, Privacy & Deployment Checklist (Wasmer.io)

### 7.1. Mandatory `.gitignore` Rules (Private Files)
The IDE AI MUST verify or append the following rules in `.gitignore` before any Git initialization or push:
```gitignore
# Sensitive Environment & Credentials (PRIVATE)
.env
.env.*
!.env.example

# Database Backups & Local SQLite/SQL Dumps (PRIVATE)
*.sql
*.sqlite
*.sqlite3

# Application Logs & Encryption Keys (PRIVATE)
/storage/logs/*.log
/storage/*.key

# Dependencies & Build Artifacts
/vendor
/node_modules
/public/build
```

### 7.2. Production Hardening (Wasmer.io)
- Keep repository visibility **Private** during active development.
- Configure production credentials (`APP_KEY`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) exclusively inside **Wasmer Dashboard > Settings > Secrets**.
- Enforce `APP_ENV=production` and `APP_DEBUG=false` in production environment variables.
- Provide `.env.example` with dummy placeholders (`DB_DATABASE=db_shiorilist`, `DB_USERNAME=root`, `DB_PASSWORD=`) for safe documentation.

---

## 8. Implementation Milestones for IDE AI
1. **Step 1 (Setup & Security):** Configure `.env` for XAMPP MySQL (`db_shiorilist`), verify `.gitignore` private rules, and create `AdminMiddleware`.
2. **Step 2 (Database Layer):** Generate migrations, Eloquent models with relationships (`User`, `Anime`, `Comic`, `AnimeLog`, `ComicLog`), and `DatabaseSeeder` (1 Admin, 1 User, 5 sample Animes, 5 sample Comics).
3. **Step 3 (API Service & Controllers):** Build `JikanService`, `Admin\AnimeController`, `Admin\ComicController`, `User\AnimeLogController`, and `User\ComicLogController`.
4. **Step 4 (Frontend Blade UI):** Build responsive Tailwind CSS layouts for Auth (with Demo Login buttons), Admin Panel (separate Anime & Comic management + Jikan search modal), and User Workspace (separate Anime & Comic card grids with `+1 Ep` / `+1 Ch` actions).
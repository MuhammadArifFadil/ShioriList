# ShioriList — Personal Anime & Comic Tracker

**ShioriList** is a full-stack Laravel 12 web application for tracking personal Anime watchlists and Comic (`Manga`, `Manhwa`, `Manhua`, `One-shot`, `Novel`) reading lists, featuring live external API catalog search & import (Jikan REST API v4 with AniList GraphQL fallback), Role-Based Access Control (RBAC), and real-time online user monitoring.

## Key Features

- **User Workspace (`/my-animes`, `/my-comics`):**
  - Search and import titles directly from Jikan v4 / AniList GraphQL API into local MySQL/SQLite tables (`animes`, `comics`) keyed by `mal_id`.
  - Add custom/manual titles when not listed online.
  - Status filtering (`Watching`/`Reading`, `Completed`, `Plan to Watch`/`Plan to Read`, `Dropped`) with counters, full-text list search, and **Grid / List** view switcher.
  - One-click `+1 Ep` / `+1 Ch` progress increment with automatic completion when reaching total episodes/chapters.
- **Admin Monitor (`/admin/dashboard`):**
  - Protected by custom `AdminMiddleware` (`403 Forbidden` for non-admin users).
  - Live online user monitoring (active sessions within the last 5 minutes), registered account overview, and log metrics.
- **Normalized Relational Schema:**
  - Strict separation between Anime (`animes`, `anime_logs`) and Comics (`comics`, `comic_logs`) with unique user-media constraints.

## Tech Stack

- **Backend:** PHP 8.2+, Laravel 12, Eloquent ORM
- **Frontend:** Laravel Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL / SQLite
- **External APIs:** Jikan REST API v4, AniList GraphQL API (automatic fallback)

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Running Tests

```bash
php artisan test
```

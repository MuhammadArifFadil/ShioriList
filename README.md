# ShioriList — Personal Anime & Comic Tracker

**Live Website:** [https://shiorilist.wasmer.app](https://shiorilist.wasmer.app)  
*Deployed on Wasmer Edge with Managed MySQL.*

**ShioriList** is a full-stack Laravel 12 web application for tracking personal Anime watchlists and Comic (`Manga`, `Manhwa`, `Manhua`, `One-shot`, `Novel`) reading lists, featuring live external API catalog search & import (AniList GraphQL & Jikan REST API v4), Role-Based Access Control (RBAC), privacy-preserving user data encryption/hashing, and real-time online user monitoring.

## Key Features

- **User Workspace (`/my-animes`, `/my-comics`):**
  - Search and import titles directly from AniList GraphQL / Jikan v4 into local MySQL tables (`animes`, `comics`) keyed by `mal_id` (with 10-minute result caching and persistent search panel for multi-season additions).
  - Add custom/manual titles when not listed online.
  - Status filtering (`Watching`/`Reading`, `Completed`, `Plan to Watch`/`Plan to Read`, `Dropped`) with counters, search bar, **Grid / List** view switcher, and dark-themed pagination (12 items per page).
  - One-click `+1 Ep` / `+1 Ch` progress increment with automatic completion when reaching total episodes/chapters, plus automatic episode/chapter fill when selecting `Completed`.
- **Dynamic Home Showcase (`/`):**
  - Displays the user's latest added Anime and Comic cover posters with blurred ambient backdrops, or default banners for guests.
- **Security & Privacy:**
  - User emails are AES-256 encrypted in the database (`email`) and indexed via `HMAC-SHA256` (`email_hash`).
  - Session IP addresses are stored as `HMAC-SHA256` hashes (`PrivacyDatabaseSessionHandler`).
  - Admin Monitor (`/admin/dashboard`, protected by `AdminMiddleware`) displays only `sha256` hashes for emails and IPs instead of raw PII.
  - Full **Forgot Password** & **Reset Password** flow (`password_reset_tokens` keyed by `email_hash`).
- **Normalized Relational Schema:**
  - Strict separation between Anime (`animes`, `anime_logs`) and Comics (`comics`, `comic_logs`) with unique user-media constraints.

## Tech Stack

- **Backend:** PHP 8.2+ / 8.3 (Wasmer WASI), Laravel 12, Eloquent ORM
- **Frontend:** Laravel Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL (Wasmer Managed MySQL in production; SQLite/MySQL locally)
- **External APIs:** AniList GraphQL API, Jikan REST API v4 (fallback)
- **Hosting:** Wasmer Edge (`wasmer.toml`, `app.yaml`)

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

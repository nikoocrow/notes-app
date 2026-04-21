# CLAUDE.md

We're building the app described in @SPEC.MD. Read that file for general architectural task or to double-check the exact database structure, tech stack or application architecture.

Keep your replies extremely concise and focus on conveying the key infoemation. No unnecesary fluff, no long code snippets.

Whenever working with any third-party library or something similar, you MUST look up the official documentation to ensure that you´re working with up-to-date information.
Use DocsExplorer subagent for efficient documentation lookup.

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# One-time setup
composer setup          # Install deps, generate APP_KEY, run migrations, build frontend

# Development (runs server + queue + logs + Vite concurrently)
composer dev

# Testing
composer test           # PHPUnit (Feature + Unit suites)
php artisan test --filter=TestName  # Run a single test

# Frontend
npm run dev             # Vite dev server (hot reload)
npm run build           # Production build

# Code style
./vendor/bin/pint       # Auto-fix PHP style (Laravel Pint)
```

## Architecture

**Stack:** Laravel 13 (PHP 8.3) · Blade + Alpine.js · Tailwind CSS v4 · MySQL · Vite

### Core Data Model

Three application tables on top of standard Laravel scaffolding:

- **notes** — `user_id`, `title`, `content`, `is_public`
- **note_shares** — `note_id`, `shared_with_user_id`, `permission` (enum: `read|edit`)
- **users** — standard Laravel Breeze users

### Request Flow

Routes (`routes/web.php`) → Controllers (`app/Http/Controllers/`) → Policies (`app/Policies/NotePolicy.php`) → Eloquent Models (`app/Models/`) → Blade views (`resources/views/`)

Authorization is policy-based: `NotePolicy` gates access to notes by ownership and share permissions.

### Frontend

- Blade templates handle server-side rendering
- Alpine.js for client-side interactivity (no SPA framework)
- Tailwind CSS v4 — configured via `vite.config.js`, no `tailwind.config.js` file
- Google Fonts: Roboto (headings), Mulish (body)

### Infrastructure

- Docker via Laravel Sail (`compose.yaml`): Laravel app, MySQL 8.4, Mailpit (email, port 8025)
- Sessions and cache stored in the database
- Queue driver: database (background jobs via `php artisan queue:work`)
- `.env` defaults to SQLite; Docker setup uses MySQL

# FlowPilot — Step 1 Complete ✓

## What We Built

- **Laravel 12** project named `FlowPilot` (created with `composer create-project`)
- **Laravel Breeze** with **Blade** stack (login, register, password reset, profile)
- **MySQL** database connection (database: `FlowPilot`, user: `root`, password: empty)
- **Migrations** run successfully (users, cache, jobs tables)
- **Tailwind CSS** and **Alpine.js** via Vite (Breeze default)

## Commands Reference

```bash
# 1. Enter project
cd FlowPilot

# 2. Install / update dependencies (if needed)
composer install
npm install

# 3. Development assets (watch mode)
npm run dev

# 4. Database (ensure MySQL is running and database "FlowPilot" exists)
php artisan migrate

# 5. Start Laravel server
php artisan serve
```

Then open: **http://127.0.0.1:8000** — Register or login to see the dashboard.

## File Locations (Step 1)

| Purpose              | Path |
|----------------------|------|
| App entry            | `app/` |
| Routes               | `routes/web.php`, `routes/auth.php` |
| Auth views           | `resources/views/auth/`, `resources/views/layouts/` |
| Dashboard (Breeze)   | `resources/views/dashboard.blade.php` |
| Environment          | `.env` (DB_DATABASE=FlowPilot, DB_USERNAME=root, DB_PASSWORD=) |

## Next: Step 3 — Dashboard layout (sidebar, navbar, Blade + Tailwind)

Reply **"continue"** or **"Step 3"** when ready.

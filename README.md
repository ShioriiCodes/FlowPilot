# FlowPilot

**FlowPilot** is a booking and appointment management web application built with Laravel. It provides a public booking flow for customers and a role-based dashboard for business owners, admins, and staff to manage customers, services, bookings, and payments.

---

## Features

- **Landing & marketing**: Home, Features, Pricing, About
- **Public booking**: Customers can book a service for a business via a public URL (`/book/{business}`) with confirmation
- **Dashboard** (authenticated): Overview and quick access to main sections
- **Customers**: CRUD for customers (owner/admin)
- **Services**: Service catalog management (owner/admin)
- **Bookings**: Calendar view and full CRUD; calendar events API (owner/admin/staff)
- **Payments**: List and record payments (owner/admin)
- **Profile**: Edit profile, update password, delete account (Laravel Breeze)
- **Notifications**: In-app notifications with mark-as-read and read-all
- **REST API**: Token-based auth; endpoints for services, bookings, customers, payments (for mobile or external apps)

---

## Tech Stack

- **Backend**: Laravel 12, PHP 8.2+
- **Auth**: Laravel Breeze (Blade stack)
- **Frontend**: Blade, Tailwind CSS, Alpine.js
- **Build**: Vite 7
- **Database**: MySQL (default; configurable via `.env`)

---

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- MySQL (or compatible database)

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/ShioriiCodes/FlowPilot.git
cd FlowPilot
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials (e.g. `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Ensure the database exists.

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Install frontend dependencies and build assets

```bash
npm install
npm run build
```

For development with hot reload:

```bash
npm run dev
```

### 6. Start the application

**Option A — Manual (dev)**  
Terminal 1:

```bash
php artisan serve
```

Terminal 2 (if using Vite dev):

```bash
npm run dev
```

Then open **http://127.0.0.1:8000**

**Option B — Full dev stack (server, queue, logs, Vite)**  
From project root:

```bash
composer run dev
```

This runs `php artisan serve`, queue worker, Laravel Pail, and Vite with concurrently.

---

## Quick start (one-time setup)

From the project root:

```bash
composer run setup
```

This runs: `composer install`, copies `.env.example` to `.env` if missing, `php artisan key:generate`, `php artisan migrate --force`, `npm install`, and `npm run build`.  
You still need to create the database and set `.env` before running `composer run setup`.

---

## Project structure (overview)

| Purpose           | Path |
|-------------------|------|
| App logic         | `app/` |
| Routes            | `routes/web.php`, `routes/auth.php`, `routes/api.php` |
| Views             | `resources/views/` (landing, dashboard, auth, layouts, etc.) |
| Frontend assets   | `resources/css/app.css`, `resources/js/app.js` |
| Config            | `config/` |
| Migrations        | `database/migrations/` |
| Documentation    | `docs/` |

---

## Roles

- **Owner / Admin**: Full access to customers, services, bookings, payments
- **Staff**: Access to bookings (including calendar) and related views
- **User**: Profile and notifications

---

## REST API

Base URL: `/api`

- **Login**: `POST /api/login` — Body: `{ "email", "password" }` → returns `token` and `user`
- **Auth header**: `Authorization: Bearer <token>`
- **Logout**: `POST /api/logout` (authenticated)

Authenticated endpoints (scoped to the user’s business):

- **Services**: `GET /api/services`, `GET /api/services/{id}`
- **Bookings**: `GET /api/bookings`, `POST /api/bookings`, `GET /api/bookings/{id}`, `PUT/PATCH /api/bookings/{id}`, `DELETE /api/bookings/{id}`
- **Customers**: `GET /api/customers`, `GET /api/customers/{id}`
- **Payments**: `GET /api/payments`, `GET /api/payments/{id}`

See `docs/API.md` for request/response details and conventions.

---

## Scripts

| Command             | Description |
|---------------------|-------------|
| `composer run setup` | Install deps, .env, key, migrate, npm install, npm run build |
| `composer run dev`   | Run server, queue, logs, and Vite together |
| `composer run test`  | Run PHP tests |
| `npm run dev`        | Vite dev server (hot reload) |
| `npm run build`      | Production asset build |

---

## Documentation

Additional docs are in the `docs/` folder:

- `API.md` — REST API reference
- `STEP1-COMPLETE.md` — Initial setup summary
- `STEP2-STRUCTURE.md` — Project structure
- `STEP3-DASHBOARD-LAYOUT.md` — Dashboard layout
- `STEP4-ROUTES.md` — Routes
- `STEP5-CONTROLLERS.md` — Controllers
- `STEP6-DASHBOARD-PAGE.md` — Dashboard page
- `STEP7-MODELS-MIGRATIONS.md` — Models and migrations

---

## License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).

---

## Repository

**FlowPilot**  
https://github.com/ShioriiCodes/FlowPilot

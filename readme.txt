================================================================================
FLOWPILOT
================================================================================

FlowPilot is a booking and appointment management web application built with
Laravel. It provides a public booking flow for customers and a role-based
dashboard for business owners, admins, and staff to manage customers, services,
bookings, and payments.

--------------------------------------------------------------------------------
FEATURES
--------------------------------------------------------------------------------

  - Landing & marketing: Home, Features, Pricing, About
  - Public booking: Customers can book a service for a business via a public
    URL (/book/{business}) with confirmation
  - Dashboard (authenticated): Overview and quick access to main sections
  - Customers: CRUD for customers (owner/admin)
  - Services: Service catalog management (owner/admin)
  - Bookings: Calendar view and full CRUD; calendar events API
    (owner/admin/staff)
  - Payments: List and record payments (owner/admin)
  - Profile: Edit profile, update password, delete account (Laravel Breeze)
  - Notifications: In-app notifications with mark-as-read and read-all
  - REST API: Token-based auth; endpoints for services, bookings, customers,
    payments (for mobile or external apps)

--------------------------------------------------------------------------------
TECH STACK
--------------------------------------------------------------------------------

  Backend:  Laravel 12, PHP 8.2+
  Auth:     Laravel Breeze (Blade stack)
  Frontend: Blade, Tailwind CSS, Alpine.js
  Build:   Vite 7
  Database: MySQL (default; configurable via .env)

--------------------------------------------------------------------------------
REQUIREMENTS
--------------------------------------------------------------------------------

  - PHP 8.2+
  - Composer
  - Node.js & npm
  - MySQL (or compatible database)

--------------------------------------------------------------------------------
INSTALLATION
--------------------------------------------------------------------------------

1. Clone the repository

   git clone https://github.com/ShioriiCodes/FlowPilot.git
   cd FlowPilot

2. Install PHP dependencies

   composer install

3. Environment setup

   cp .env.example .env
   php artisan key:generate

   Edit .env and set your database credentials (e.g. DB_DATABASE,
   DB_USERNAME, DB_PASSWORD). Ensure the database exists.

4. Run migrations

   php artisan migrate

5. Install frontend dependencies and build assets

   npm install
   npm run build

   For development with hot reload: npm run dev

6. Start the application

   Option A - Manual (dev):
     Terminal 1: php artisan serve
     Terminal 2: npm run dev  (if using Vite dev)
     Open http://127.0.0.1:8000

   Option B - Full dev stack (server, queue, logs, Vite):
     composer run dev

--------------------------------------------------------------------------------
QUICK START (ONE-TIME SETUP)
--------------------------------------------------------------------------------

   composer run setup

   This runs: composer install, copies .env.example to .env if missing,
   php artisan key:generate, php artisan migrate --force, npm install, and
   npm run build. Create the database and set .env before running it.

--------------------------------------------------------------------------------
PROJECT STRUCTURE (OVERVIEW)
--------------------------------------------------------------------------------

  App logic:       app/
  Routes:          routes/web.php, routes/auth.php, routes/api.php
  Views:           resources/views/ (landing, dashboard, auth, layouts, etc.)
  Frontend assets: resources/css/app.css, resources/js/app.js
  Config:          config/
  Migrations:      database/migrations/
  Documentation:   docs/

--------------------------------------------------------------------------------
ROLES
--------------------------------------------------------------------------------

  Owner / Admin: Full access to customers, services, bookings, payments
  Staff:         Access to bookings (including calendar) and related views
  User:          Profile and notifications

--------------------------------------------------------------------------------
REST API
--------------------------------------------------------------------------------

  Base URL: /api

  Login:   POST /api/login
           Body: { "email", "password" } -> returns token and user

  Auth:    Header: Authorization: Bearer <token>

  Logout:  POST /api/logout (authenticated)

  Authenticated endpoints (scoped to the user's business):

    Services:  GET /api/services, GET /api/services/{id}
    Bookings:  GET /api/bookings, POST /api/bookings, GET /api/bookings/{id},
               PUT/PATCH /api/bookings/{id}, DELETE /api/bookings/{id}
    Customers: GET /api/customers, GET /api/customers/{id}
    Payments:  GET /api/payments, GET /api/payments/{id}

  See docs/API.md for request/response details and conventions.

--------------------------------------------------------------------------------
SCRIPTS
--------------------------------------------------------------------------------

  composer run setup   Install deps, .env, key, migrate, npm install, build
  composer run dev     Run server, queue, logs, and Vite together
  composer run test   Run PHP tests
  npm run dev          Vite dev server (hot reload)
  npm run build        Production asset build

--------------------------------------------------------------------------------
DOCUMENTATION
--------------------------------------------------------------------------------

  docs/API.md                  REST API reference
  docs/STEP1-COMPLETE.md       Initial setup summary
  docs/STEP2-STRUCTURE.md      Project structure
  docs/STEP3-DASHBOARD-LAYOUT.md   Dashboard layout
  docs/STEP4-ROUTES.md         Routes
  docs/STEP5-CONTROLLERS.md    Controllers
  docs/STEP6-DASHBOARD-PAGE.md Dashboard page
  docs/STEP7-MODELS-MIGRATIONS.md  Models and migrations

--------------------------------------------------------------------------------
LICENSE
--------------------------------------------------------------------------------

  MIT License - https://opensource.org/licenses/MIT

--------------------------------------------------------------------------------
REPOSITORY
--------------------------------------------------------------------------------

  FlowPilot
  https://github.com/ShioriiCodes/FlowPilot

================================================================================

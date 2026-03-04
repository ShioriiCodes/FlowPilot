# FlowPilot — Step 4 Complete ✓ (Dashboard Routes)

## What We Built

- **Dashboard route group** under `auth` + `verified` middleware.
- **Named routes**: `dashboard`, `customers.index`, `services.index`, `bookings.index`, `payments.index`.
- **Placeholder views** for each section so sidebar links work: `customers/index`, `services/index`, `bookings/index`, `payments/index`.
- **Sidebar** updated to use `route()` and `request()->routeIs()` for correct active states.

## Routes Summary

| Method | URI         | Name             | Middleware   |
|--------|-------------|------------------|--------------|
| GET    | /dashboard  | dashboard        | auth, verified |
| GET    | /customers  | customers.index  | auth, verified |
| GET    | /services   | services.index   | auth, verified |
| GET    | /bookings   | bookings.index   | auth, verified |
| GET    | /payments   | payments.index   | auth, verified |

## File Changes

| File | Change |
|------|--------|
| `routes/web.php` | Grouped dashboard routes, added customers/services/bookings/payments |
| `resources/views/customers/index.blade.php` | Placeholder view |
| `resources/views/services/index.blade.php` | Placeholder view |
| `resources/views/bookings/index.blade.php` | Placeholder view |
| `resources/views/payments/index.blade.php` | Placeholder view |
| `resources/views/layouts/dashboard.blade.php` | Sidebar links use `route()` and `routeIs()` |

## Next: Step 5 — Dashboard controllers

Reply **"Step 5"** or **"Continue"** when ready.

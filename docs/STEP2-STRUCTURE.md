# FlowPilot — SaaS Project Structure (Step 2)

## Folder Structure

```
app/
├── Actions/          # Single-responsibility operations (e.g. CreateBooking, SendInvoice)
├── Models/           # Eloquent models (User, Customer, Service, Booking, Payment)
├── Repositories/     # Data access abstraction (optional; keeps queries out of controllers)
├── Services/         # Business logic layer (orchestration, workflows, external APIs)
├── Http/
│   └── Controllers/
└── ...

resources/views/
├── dashboard/        # Dashboard pages (index, widgets)
├── customers/        # Customer list, create, edit, show
├── services/        # Service catalog views
├── bookings/         # Booking calendar, create, edit
├── payments/         # Payment list, invoice views
├── auth/             # Breeze: login, register, etc.
└── layouts/          # Shared layouts (app, guest, dashboard)
```

## Why This Structure Works for SaaS

| Layer | Purpose | Benefit |
|-------|---------|---------|
| **Models** | Data + relationships | Single source of truth; easy to test and reuse. |
| **Services** | Business logic & workflows | Controllers stay thin; logic is reusable (API, jobs, CLI). |
| **Actions** | One-off operations | Clear naming (e.g. `CreateBooking`); easy to test and queue. |
| **Repositories** | Data access | Swap implementations; simplify controllers; centralize queries. |
| **Views by feature** | dashboard/, customers/, etc. | Find views by feature; scale with new modules. |

## Usage Conventions

- **Controllers**: Handle HTTP only — validate input, call Services/Actions, return views or redirects.
- **Services**: Multi-step or cross-model logic (e.g. `BookingService::create()`).
- **Actions**: Single responsibility (e.g. `SendBookingConfirmation`).
- **Repositories**: When you want to abstract Eloquent (e.g. `CustomerRepository::findActive()`).

Next: **Step 3** — Dashboard layout (sidebar, navbar, main content).

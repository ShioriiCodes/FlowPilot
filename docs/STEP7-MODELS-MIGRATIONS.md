# FlowPilot — Step 7 Complete ✓ (Database Models & Migrations)

## What We Built

### Models & migrations (order)

1. **Customer** — `user_id`, name, email, phone, address  
2. **Service** — `user_id`, name, description, price, duration_minutes  
3. **Booking** — `user_id`, customer_id, service_id, scheduled_at, status, notes  
4. **Payment** — `user_id`, booking_id (nullable), customer_id, amount, payment_method, status, paid_at  

All scoped by `user_id` (data per user). Foreign keys with cascade/nullOnDelete as appropriate.

### Model relationships

- **User**: hasMany customers, services, bookings, payments  
- **Customer**: belongsTo user; hasMany bookings, payments  
- **Service**: belongsTo user; hasMany bookings  
- **Booking**: belongsTo user, customer, service; hasMany payments  
- **Payment**: belongsTo user, booking (nullable), customer  

### DashboardController

Uses real counts:

- `totalCustomers` = `Customer::where('user_id', $user->id)->count()`
- `totalBookings` = `Booking::where('user_id', $user->id)->count()`
- `totalRevenue` = `Payment::where('user_id', $user->id)->where('status', 'completed')->sum('amount')`

### Profile redesign

- **Profile** uses **dashboard layout** (sidebar + top bar).
- **Settings** page: three cards — Profile information, Update password, Delete account.
- Styling aligned with dashboard: slate/indigo, rounded-xl cards, same form controls.

## Migration files (run order)

- `2026_03_04_185726_create_customers_table.php`
- `2026_03_04_185727_create_services_table.php`
- `2026_03_04_185728_create_bookings_table.php`
- `2026_03_04_185729_create_payments_table.php`

## Commands

```bash
php artisan migrate
```

## Next

Add CRUD for Customers, Services, Bookings, and Payments as needed.

# FlowPilot REST API

Base URL: `/api`

## Authentication

- **Login:** `POST /api/login`  
  Body: `{ "email": "user@example.com", "password": "secret" }`  
  Returns: `{ "token": "...", "user": { "id", "name", "email" } }`

- **Authenticated requests:** Send the token in the header:  
  `Authorization: Bearer <token>`

- **Logout:** `POST /api/logout` (requires auth). Revokes the current token.

## Endpoints

All endpoints below require `Authorization: Bearer <token>`. Data is scoped to the authenticated user's business.

### Services

- `GET /api/services` — List services (paginated)
- `GET /api/services/{id}` — Show one service

### Bookings

- `GET /api/bookings` — List bookings (paginated, with customer and service)
- `POST /api/bookings` — Create booking  
  Body: `customer_id`, `service_id`, `scheduled_at` (ISO 8601), optional `status`, `notes`
- `GET /api/bookings/{id}` — Show one booking
- `PUT/PATCH /api/bookings/{id}` — Update booking
- `DELETE /api/bookings/{id}` — Delete booking

### Customers

- `GET /api/customers` — List customers (paginated)
- `GET /api/customers/{id}` — Show one customer

### Payments

- `GET /api/payments` — List payments (paginated)
- `GET /api/payments/{id}` — Show one payment

## REST conventions

- **Content-Type:** `application/json`
- **Accept:** `application/json`
- **Status codes:** 200 OK, 201 Created, 204 No Content, 400 Validation Error, 401 Unauthorized, 403 Forbidden, 404 Not Found
- **Validation errors:** 422 with `{ "message": "...", "errors": { "field": ["..."] } }`
- **Pagination:** Laravel default (e.g. `meta`, `links`, `data` on index endpoints)

## Mobile app usage

1. Call `POST /api/login` with email and password to get a token.
2. Store the token securely and send it as `Authorization: Bearer <token>` on every request.
3. Use `GET /api/services` to show available services, `GET /api/bookings` to show bookings, and `POST /api/bookings` to create a booking from the app.

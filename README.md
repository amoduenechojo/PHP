# Hotel App

A small PHP hotel management API for managing guests, rooms, and reservations,
with double-booking prevention built into the booking workflow.

## Architecture

Plain PHP, no framework. Four layers, each with one job:

```
Router → Controller → Service → Repository → Database
```

- **Repositories** (`repositories/`) run the raw SQL against PDO. They know
  nothing about validation or business rules — they read and write rows.
- **Services** (`services/`) hold the business rules: required fields, valid
  formats, uniqueness checks, and the reservation booking rules described
  below. Controllers never talk to repositories directly.
- **Controllers** (`controllers/`) translate HTTP in and out — read the
  request body, call the service, map the result (or the exception it threw)
  to a JSON response and status code.
- **`routes/Router.php`** is a small hand-rolled router: register a method +
  path pattern (`{id}` placeholders become `\d+`) against a handler, then
  `dispatch()` matches the incoming request to one. `index.php` wires the
  route files together and dispatches every request.

Every repository and service accepts its dependency as an optional
constructor argument (e.g. `new GuestRepository($pdo)`,
`new GuestService($repository)`). In production nothing is passed and each
class builds its own real dependency, exactly as the original code did —
the parameter only exists so tests can substitute a mock instead of hitting
a real database.

### Models

- **Guests** — `id`, `name`, `email`, `phoneNumber`.
- **Room** — `id`, `roomNumber`, `roomType` (`RoomType` enum), `price`,
  `status` (`RoomStatus` enum). `isAvailable()` reflects whether the room is
  bookable at all.
- **Reservation** — `id`, `guestId`, `roomId`, `checkInDate`, `checkOutDate`,
  `status` (`ReservationStatus` enum, defaults to `PENDING`).

Two enums intentionally track two different things:

- **`RoomStatus`** (`available` / `maintenance`) is set by staff and answers
  "is this room in service at all?"
- **`ReservationStatus`** (`pending` / `confirmed` / `cancelled`) tracks a
  single booking's lifecycle.

Whether a specific room is free on specific dates is answered by checking
for overlapping reservations, not by a room-level flag — a room can be
`available` and still be fully booked for a given week.

### Reservation booking rules

`ReservationServices::createReservation()` enforces, in order:

1. Check-in and check-out dates are present and parseable.
2. Check-in is not in the past.
3. Check-out is after check-in.
4. The guest exists.
5. The room exists and its status is `available` (not under maintenance).
6. The room has no other non-cancelled reservation whose dates overlap the
   requested range.

Any failure throws a `ValidationException`, which controllers turn into a
`400` response with the message. `confirmReservation()` and
`cancelReservation()` transition a reservation's status and 404 if it
doesn't exist.

## Diagrams

- [Class diagram](docs/class-diagram.md) — models, enums, and the
  repository/service/controller layers.
- [Use case diagram](docs/use-case-diagram.md) — Guest and Hotel Staff
  actors and what each can do.
- [Activity diagram](docs/activity-diagram-booking.md) — the booking
  validation flow step by step.

## Setup

Requirements: PHP 8.1+, the `pdo_mysql` extension, MySQL, and
[Composer](https://getcomposer.org).

```bash
composer install
```

Create the database and tables:

```bash
mysql -u root -p < database/schema.sql
```

`config/Database.php` connects to `localhost`, database `hotel_management`,
user `root`, empty password — update it to match your environment.

Serve the app with PHP's built-in server, routed through `index.php`:

```bash
php -S localhost:8000 index.php
```

## API

All responses are JSON: `{"success": true, "data": ...}` or
`{"success": false, "message": "..."}`. Status codes: `200`/`201` success,
`400` validation failure, `404` not found, `500` database error.

| Method | Path                        | Description                     |
|--------|-----------------------------|----------------------------------|
| GET    | `/guests`                   | List all guests                 |
| GET    | `/guests/{id}`               | Get one guest                   |
| POST   | `/guests`                   | Create a guest                  |
| PUT    | `/guests/{id}`               | Update a guest                  |
| DELETE | `/guests/{id}`               | Delete a guest                  |
| GET    | `/rooms`                    | List all rooms                  |
| GET    | `/rooms/available`          | List rooms with status available|
| GET    | `/rooms/{id}`                | Get one room                    |
| POST   | `/rooms`                    | Create a room                   |
| PUT    | `/rooms/{id}`                | Update a room                   |
| DELETE | `/rooms/{id}`                | Delete a room                   |
| GET    | `/reservations`             | List all reservations           |
| GET    | `/reservations/{id}`         | Get one reservation             |
| POST   | `/reservations`             | Create a reservation (`pending`)|
| PUT    | `/reservations/{id}`         | Update a reservation             |
| PATCH  | `/reservations/{id}/confirm` | Confirm a reservation            |
| PATCH  | `/reservations/{id}/cancel`  | Cancel a reservation             |
| DELETE | `/reservations/{id}`         | Delete a reservation            |

Example — book a room:

```bash
curl -X POST http://localhost:8000/reservations \
  -H "Content-Type: application/json" \
  -d '{"guest_id":1,"room_id":1,"check_in_date":"2026-08-10","check_out_date":"2026-08-14"}'
```

## Tests

The suite was written test-first against the service and repository
contracts described above, using PHPUnit test doubles (no live database
required to run it):

- `tests/Unit/Models` — enum/getter/setter behavior.
- `tests/Unit/Services` — business rules, with repositories mocked. This is
  where the booking edge cases (past dates, inverted date ranges, missing
  guest/room, room under maintenance, overlapping dates, duplicate
  email/room number) are covered.
- `tests/Unit/Controllers` — request → JSON response/status mapping, with
  services mocked.
- `tests/Unit/Routing` — `Router` path-matching, method-matching, and the
  404 fallback.
- `tests/Integration/Repositories` — verifies each repository builds the
  correct SQL and binds the correct parameters, against a mocked `PDO`.

Run everything with:

```bash
composer test
```

or directly:

```bash
vendor/bin/phpunit
```

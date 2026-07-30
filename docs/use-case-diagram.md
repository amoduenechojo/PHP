# Use Case Diagram

Two actors: the **Guest**, whose bookings the system exists to manage, and
**Hotel Staff**, who operate the front desk and inventory. There is no
authentication layer in this API, so in practice staff carry out every
action on the system — a guest's use cases represent requests staff act on
for them (in person, by phone, or through a front-end that calls this API).

```mermaid
flowchart LR
    Guest([Guest])
    Staff([Hotel Staff])

    subgraph System[Hotel Management System]
        UC1([Book a Room])
        UC2([Check Room Availability])
        UC3([Cancel a Reservation])
        UC4([View a Reservation])
        UC5([Register a Guest])
        UC6([Manage Guest Records])
        UC7([Manage Room Inventory])
        UC8([Confirm a Reservation])
        UC9([View All Reservations])
    end

    Guest --> UC1
    Guest --> UC3
    Guest --> UC4

    Staff --> UC5
    Staff --> UC6
    Staff --> UC7
    Staff --> UC8
    Staff --> UC9
    Staff --> UC3

    UC1 -. includes .-> UC2
    UC1 -. includes .-> UC5
```

- **Book a Room** always includes **Check Room Availability** — a booking is
  only accepted once the room is confirmed free for the requested dates —
  and implicitly relies on the guest being registered.
- **Cancel a Reservation** is available to both actors: a guest cancelling
  their own stay, or staff cancelling on request or due to an operational
  issue (e.g. the room going into maintenance).
- **Confirm a Reservation** is a staff-only action that moves a booking from
  `pending` to `confirmed`.

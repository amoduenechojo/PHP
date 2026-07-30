# Activity Diagram — Booking a Room

This traces the exact validation order implemented in
`ReservationServices::createReservation()`: date checks, then guest/room
checks, then the overlap check, before anything is written.

```mermaid
flowchart TD
    Start([Guest requests a booking]) --> Input[/Submit guest_id, room_id, check_in_date, check_out_date/]
    Input --> DatesValid{Dates present & parseable?}
    DatesValid -- No --> Reject1[400: invalid dates]
    DatesValid -- Yes --> PastCheck{Check-in date in the past?}
    PastCheck -- Yes --> Reject2[400: check-in in the past]
    PastCheck -- No --> OrderCheck{Check-out after check-in?}
    OrderCheck -- No --> Reject3[400: invalid date range]
    OrderCheck -- Yes --> GuestCheck{Guest exists?}
    GuestCheck -- No --> Reject4[400: guest not found]
    GuestCheck -- Yes --> RoomCheck{Room exists?}
    RoomCheck -- No --> Reject5[400: room not found]
    RoomCheck -- Yes --> StatusCheck{Room status is available?}
    StatusCheck -- No --> Reject6[400: room under maintenance]
    StatusCheck -- Yes --> OverlapCheck{Overlapping reservation for these dates?}
    OverlapCheck -- Yes --> Reject7[400: room already booked]
    OverlapCheck -- No --> Create[Insert reservation with status = PENDING]
    Create --> Respond[201 Created]

    Reject1 --> End([End])
    Reject2 --> End
    Reject3 --> End
    Reject4 --> End
    Reject5 --> End
    Reject6 --> End
    Reject7 --> End
    Respond --> End
```

Every rejection branch raises a `ValidationException`, which
`BaseController::handle()` catches and turns into an HTTP `400` response
carrying the exception's message — no branch above needs its own
error-handling code in the controller.

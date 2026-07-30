# Class Diagram

Domain models on top, the repository → service → controller layers below
them, each depending only on the layer directly beneath it.

```mermaid
classDiagram
    class Guests {
        +int id
        +string name
        +string email
        +string phoneNumber
        +getId() int
        +getName() string
        +getEmail() string
        +getPhoneNumber() string
        +setPhoneNumber(phoneNumber)
    }

    class Room {
        +int id
        +string roomNumber
        +RoomType roomType
        +float price
        +RoomStatus status
        +getId() int
        +getRoomNumber() string
        +setRoomNumber(roomNumber)
        +getRoomType() RoomType
        +setRoomType(roomType)
        +getPrice() float
        +setPrice(price)
        +getStatus() RoomStatus
        +setStatus(status)
        +isAvailable() bool
    }

    class Reservation {
        +int id
        +int guestId
        +int roomId
        +string checkInDate
        +string checkOutDate
        +ReservationStatus status
        +getId() int
        +getGuestId() int
        +setGuestId(guestId)
        +getRoomId() int
        +setRoomId(roomId)
        +getCheckInDate() string
        +setCheckInDate(date)
        +getCheckOutDate() string
        +setCheckOutDate(date)
        +getStatus() ReservationStatus
        +setStatus(status)
    }

    class RoomType {
        <<enumeration>>
        SINGLE
        DELUXE
        SUITE
        EXECUTIVE
    }

    class RoomStatus {
        <<enumeration>>
        AVAILABLE
        MAINTENANCE
    }

    class ReservationStatus {
        <<enumeration>>
        PENDING
        CONFIRMED
        CANCELLED
    }

    class GuestRepository {
        -PDO connection
        +getAllGuests() array
        +getGuestById(id) array
        +getGuestByEmail(email) array
        +createGuest(data) bool
        +updateGuest(id, data) bool
        +deleteGuest(id) bool
    }

    class RoomRepository {
        -PDO connection
        +getAllRooms() array
        +getRoomById(id) array
        +getRoomByNumber(roomNumber) array
        +getAvailableRooms() array
        +createRoom(data) bool
        +updateRoom(id, data) bool
        +deleteRoom(id) bool
    }

    class ReservationRepository {
        -PDO connection
        +getAllReservations() array
        +getReservationById(id) array
        +hasOverlappingReservation(roomId, checkIn, checkOut, excludeId) bool
        +createReservation(data) bool
        +updateReservation(id, data) bool
        +updateReservationStatus(id, status) bool
        +deleteReservation(id) bool
    }

    class GuestService {
        -GuestRepository repository
        +getAllGuests() array
        +getGuestById(id) array
        +createGuest(data) bool
        +updateGuest(id, data) bool
        +deleteGuest(id) bool
    }

    class RoomService {
        -RoomRepository repository
        +getAllRooms() array
        +getRoomById(id) array
        +getAvailableRooms() array
        +createRoom(data) bool
        +updateRoom(id, data) bool
        +deleteRoom(id) bool
        +roomExists(id) bool
    }

    class ReservationServices {
        -ReservationRepository repository
        -RoomRepository roomRepository
        -GuestRepository guestRepository
        +getAllReservations() array
        +getReservationById(id) array
        +createReservation(data) bool
        +updateReservation(id, data) bool
        +confirmReservation(id) bool
        +cancelReservation(id) bool
        +deleteReservation(id) bool
    }

    class BaseController {
        <<abstract>>
        #jsonResponse(statusCode, payload)
        #getRequestBody() array
        #handle(action)
    }

    class GuestsController {
        -GuestService service
        +getAllGuests()
        +getGuestById(id)
        +createGuest()
        +updateGuest(id)
        +deleteGuest(id)
    }

    class RoomController {
        -RoomService service
        +getAllRooms()
        +getAvailableRooms()
        +getRoomById(id)
        +createRoom()
        +updateRoom(id)
        +deleteRoom(id)
    }

    class ReservationController {
        -ReservationServices service
        +getAllReservations()
        +getReservationById(id)
        +createReservation()
        +updateReservation(id)
        +confirmReservation(id)
        +cancelReservation(id)
        +deleteReservation(id)
    }

    class ValidationException {
        <<exception>>
    }

    class Database {
        -string host
        -string dbname
        -string username
        -string password
        +connect() PDO
    }

    class Router {
        -array routes
        +get(path, handler)
        +post(path, handler)
        +put(path, handler)
        +patch(path, handler)
        +delete(path, handler)
        +dispatch(method, uri)
    }

    Room "1" --> "1" RoomType : roomType
    Room "1" --> "1" RoomStatus : status
    Reservation "1" --> "1" ReservationStatus : status
    Reservation "*" --> "1" Guests : guestId
    Reservation "*" --> "1" Room : roomId

    GuestsController --|> BaseController
    RoomController --|> BaseController
    ReservationController --|> BaseController

    GuestsController --> GuestService
    RoomController --> RoomService
    ReservationController --> ReservationServices

    GuestService --> GuestRepository
    RoomService --> RoomRepository
    ReservationServices --> ReservationRepository
    ReservationServices --> RoomRepository
    ReservationServices --> GuestRepository

    GuestRepository --> Database
    RoomRepository --> Database
    ReservationRepository --> Database

    GuestService ..> ValidationException : throws
    RoomService ..> ValidationException : throws
    ReservationServices ..> ValidationException : throws
```

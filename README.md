# IIUM Gombak Masjid Activity Manager

A Laravel web application to manage classes, talks and events at the IIUM Gombak masjid.

## 1. Group Members

| No | Name | Matric No |
|----|------|-----------|
| 1 | Member 1 | 2xxxxxx |
| 2 | Member 2 | 2xxxxxx |
| 3 | Member 3 | 2xxxxxx |
| 4 | Member 4 | 2xxxxxx |

## 2. Project Title

IIUM Gombak Masjid Activity Manager

## 3. Introduction

The masjid at IIUM Gombak holds many classes, talks and events. Today, most news is shared by posters and chat groups. It is easy to miss an event. Staff also find it hard to know how many people will come.

This web application puts all masjid activities in one place. Masjid staff (admin) can add, edit and delete events. Students and staff (users) can see the events, search them and register to join. The application is built with Laravel using the Model-View-Controller (MVC) pattern, routes and CRUD operations.

All content in this application is Shariah-compliant.

## 4. Objectives

1. To build a web application that lists all activities of the IIUM Gombak masjid in one place.
2. To let the masjid admin add, view, edit and delete events (CRUD).
3. To let users register for events and see the events they joined.
4. To apply Laravel MVC, routes, Blade views, Eloquent models and user authentication.
5. To share da'wah content with posters, audio and video of talks.

## 5. Features and Functionalities

### For all visitors
- View the home page with upcoming events
- View event details (title, speaker, date, time, venue, poster)
- Search events by title
- Filter events by category (for example: Tafsir, Fiqh, Quran Class, Community Event)
- Listen to audio or watch video of past talks

### For users (logged in)
- Register and log in
- Register for an event
- View "My Registrations"
- Cancel a registration
- Edit own profile

### For admin (logged in)
- Create, read, update and delete events (CRUD)
- Upload an event poster
- Add audio or video link for a talk
- Create, read, update and delete categories
- View the list of people registered for each event
- Set the maximum number of participants

### Media
- Text: event details and descriptions
- Graphics: event posters and masjid photos
- Audio: lecture recordings
- Video: talk recordings
- Interactive: search, filter and register button

## 6. ERD

```mermaid
erDiagram
    USERS ||--o{ EVENTS : "creates (admin)"
    USERS ||--o{ REGISTRATIONS : makes
    CATEGORIES ||--o{ EVENTS : groups
    EVENTS ||--o{ REGISTRATIONS : receives

    USERS {
        bigint id PK
        string name
        string email
        string matric_no
        string phone
        string password
        string role "admin or user"
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        text description
        timestamp created_at
        timestamp updated_at
    }

    EVENTS {
        bigint id PK
        bigint category_id FK
        bigint user_id FK
        string title
        text description
        string speaker
        string venue
        date event_date
        time start_time
        time end_time
        int capacity
        string poster
        string media_type "audio or video"
        string media_url
        timestamp created_at
        timestamp updated_at
    }

    REGISTRATIONS {
        bigint id PK
        bigint user_id FK
        bigint event_id FK
        string status "registered or cancelled"
        timestamp created_at
        timestamp updated_at
    }
```

### Table relationships

| Relationship | Type | Meaning |
|--------------|------|---------|
| Category to Event | One to many | One category has many events |
| User (admin) to Event | One to many | One admin creates many events |
| User to Registration | One to many | One user can make many registrations |
| Event to Registration | One to many | One event can have many registrations |
| User to Event (through registrations) | Many to many | Many users join many events |

## 7. Sequence Diagram

Flow: a user registers for an event.

```mermaid
sequenceDiagram
    actor User
    participant View as Blade View
    participant Route as routes/web.php
    participant Auth as Auth Middleware
    participant Controller as RegistrationController
    participant Model as Registration and Event Models
    participant DB as Database

    User->>View: Open event details page
    View->>Route: GET /events/{id}
    Route->>Controller: EventController show()
    Controller->>Model: Event::find(id)
    Model->>DB: SELECT event
    DB-->>Model: Event data
    Model-->>Controller: Event
    Controller-->>View: Return event page
    View-->>User: Show event and Register button

    User->>View: Click Register
    View->>Route: POST /events/{id}/register
    Route->>Auth: Check if user is logged in
    alt Not logged in
        Auth-->>User: Redirect to login page
    else Logged in
        Auth->>Controller: store()
        Controller->>Model: Check capacity and old registration
        Model->>DB: SELECT registrations
        DB-->>Model: Count
        alt Event is full or already registered
            Model-->>Controller: Not allowed
            Controller-->>View: Back with error message
            View-->>User: Show error
        else Can register
            Controller->>Model: Registration::create()
            Model->>DB: INSERT registration
            DB-->>Model: Saved
            Model-->>Controller: Success
            Controller-->>View: Redirect to My Registrations with success message
            View-->>User: Show updated list
        end
    end
```

## 8. Mock-up

Add your images to an `images` folder in this repository.

| Page | Image | What the page shows |
|------|-------|---------------------|
| Home | ![Home](images/home.png) | Navigation bar, masjid banner, upcoming events, search box |
| Login and Register | ![Login](images/login.png) | Email and password form, link to register |
| Event list | ![Events](images/events.png) | Event cards with poster, title, date, category filter |
| Event details | ![Detail](images/detail.png) | Poster, speaker, venue, time, audio or video player, Register button |
| My Registrations | ![My registrations](images/my-registrations.png) | Table of joined events with Cancel button |
| Admin event form | ![Admin form](images/admin-form.png) | Form to add or edit an event with poster upload |
| Admin event list | ![Admin list](images/admin-list.png) | Table of events with Edit and Delete buttons |

## 9. Planned Laravel Components

| Component | Plan |
|-----------|------|
| Routes | `Route::resource` for events and categories, extra routes for register and cancel |
| Controllers | `EventController`, `CategoryController`, `RegistrationController`, `ProfileController` |
| Models | `User`, `Category`, `Event`, `Registration` |
| Views | Blade layout with shared navigation bar and footer |
| Authentication | Laravel Breeze (register, login, logout) with admin and user roles |
| Database | MySQL with migrations and seeders |

## 10. References

1. Laravel. (n.d.). *Laravel Documentation*. https://laravel.com/docs
2. Laravel. (n.d.). *Eloquent: Getting Started*. https://laravel.com/docs/eloquent
3. Laravel. (n.d.). *Blade Templates*. https://laravel.com/docs/blade
4. Mermaid. (n.d.). *Mermaid Documentation*. https://mermaid.js.org
5. Class handouts, course name and code.

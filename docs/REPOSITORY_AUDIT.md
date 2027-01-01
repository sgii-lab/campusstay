# Repository Audit

> Historical record. Slice 1.1 has since removed most of the code described here. Current state: [PROJECT_STATUS.md](PROJECT_STATUS.md).

Audit of the code at commit `86c3365`, made on 2026-12-18. The target design is in [SYSTEM_ARCHITECTURE.md](SYSTEM_ARCHITECTURE.md).

## 1. Summary

CampusStay is a server-rendered Laravel 12 monolith. Landlords submit properties, admins approve them, and students browse approved ones. It works as a small property directory, but the new brief needs a different data model.

The main workflow is broken, though: a student cannot currently request a property, and any landlord can edit or delete another landlord's listings. Section 6 lists every defect found.

## 2. Stack

| Layer | Technology |
|---|---|
| Runtime | PHP ^8.2, Laravel 12.64.0 |
| Admin | Filament 3.3.54, Livewire 3.8.2 |
| Public and user pages | Blade, Tailwind 3, Alpine, built with Vite 7 |
| Auth | Laravel Breeze, session-based |
| Database | MySQL |
| Sessions, cache, queue | Database-backed |
| Files | Local `public` disk for property images |
| Messaging | Meta WhatsApp Cloud API; `twilio/sdk` is installed but unused |
| CI | GitHub Actions with MySQL 8 |

## 3. System view (current)

```mermaid
flowchart LR
    V[Visitor] --> WEB
    S[Student] --> WEB
    L[Landlord] --> WEB
    A[Admin] --> FIL
    M[Meta WhatsApp] -->|GET and POST /webhook| WA

    subgraph APP[Laravel monolith]
        WEB[Web routes and Blade] --> PC[PropertyController]
        WEB --> LC[LandlordController]
        WEB --> PR[ProfileController]
        WEB --> CC[ContactController]
        FIL[Filament panel /admin] --> MOD
        WA[WhatsAppController]
        PC --> MOD[Eloquent models]
        LC --> MOD
        PR --> MOD
        PC --> N[Notifications]
    end

    MOD --> DB[(MySQL)]
    N --> DB
    N --> MAIL[Mail]
    LC --> FS[Public disk: images]
    WA --> META[Meta Graph API]
```

## 4. Roles and access

All three roles share the `users` table, separated by the `role` column.

| Role | Guard | Entry point | Enforcement today |
|---|---|---|---|
| Visitor | none | `/` | Sees approved properties only |
| Student | `web` | `/student/dashboard` | Only `auth`; any signed-in role can use student routes |
| Landlord | `web` | `/landlord/dashboard` | `LandlordMiddleware` checks role, but nothing checks ownership |
| Admin | `admin` | `/admin` | `AdminOnly` plus Filament `Authenticate` |

`web` and `admin` are separate sessions, so an admin who signs in at `/login` must sign in again at `/admin/login`.

## 5. Main workflow

```mermaid
sequenceDiagram
    actor L as Landlord
    actor A as Admin
    actor S as Student
    participant App
    participant DB
    L->>App: Submit property
    App->>DB: properties (pending)
    A->>App: Approve in Filament
    App->>DB: properties (approved)
    S->>App: Browse home page
    S->>App: Request property
    Note over S,App: BROKEN: returns 500, and no page has a request button
    App->>DB: property_requests (pending)
    App->>L: Email and in-app notification
    L->>App: Open dashboard
    Note over L,App: BROKEN: dashboard reads student_property_requests instead
    L->>App: Approve or reject
    Note over App,S: MISSING: the student is never notified
```

## 6. Defects found

**Proof** column: *Run* means I reproduced it in an isolated copy on SQLite. *Read* means it comes from reading the code or configuration.

### Critical

| # | Defect | Location | Proof |
|---|---|---|---|
| C1 | Any landlord can edit or delete any other landlord's property | `app/Http/Controllers/LandlordController.php:70-85` | Run (update, delete) |
| C2 | Any landlord can approve or reject any request | `LandlordController.php:50-66` | Run (approve) |
| C3 | Requesting a property returns 500: `auth()->id` should be `auth()->id()` | `PropertyController.php:155` | Run |
| C4 | Requests are written to `property_requests`, but the landlord dashboard reads `student_property_requests` | `Property.php:34`, `landlord/dashboard.blade.php:66` | Run |
| C5 | Admins get 403 at `/admin` whenever `APP_ENV` is not `local`, because `User` does not implement `FilamentUser` | `User.php:15` | Run |
| C6 | A known admin password is committed in the seeder, which overwrites the admin's password each time it runs | `AdminUserSeeder.php:17` | Read |
| C7 | With a cached config, PHPUnit uses the cached database and `RefreshDatabase` wipes it. The local cache currently points at `campusstay_db` | `bootstrap/cache/config.php` | Run (scratch database wiped) |

### High

| # | Defect | Location | Proof |
|---|---|---|---|
| H1 | `composer audit` reports 139 advisories across 25 packages, including 1 critical and 2 high for `laravel/framework` | `composer.lock` | Run |
| H2 | `/dashboard` returns 500. Email verification and password confirmation redirect there by default | `routes/web.php:91` | Run (`/dashboard`) |
| H3 | Landlords created in Filament get the role `student`; the role hook is on the resource, not the page | `LandlordResource.php:68` | Run |
| H4 | Editing a landlord in Filament without retyping the password fails with a database error. `StudentResource` uses the same field | `LandlordResource.php:32`, `StudentResource.php:33` | Run (landlord) |
| H5 | Student preferences report success but are never saved | `User.php:25` | Run |
| H6 | Changing to an email already in use returns 500; a changed email also stays marked verified | `ProfileController.php:81` | Run (duplicate) |
| H7 | The contact form says "sent" but discards the message | `ContactController.php:18` | Run |
| H8 | Approved properties stay approved after a landlord edits them, so review can be bypassed | `LandlordController.php:75` | Run |
| H9 | `POST /webhook` is not exempt from CSRF, so Meta's messages would be rejected with 419 | `bootstrap/app.php:16` | Read |
| H10 | WhatsApp settings use `env()` outside config, so they are null once config is cached. Verification then accepts a request with no token | `WhatsAppController.php:18,69,72` | Run (null token) |
| H11 | Incoming WhatsApp messages are not signature-checked, and full payloads are logged | `WhatsAppController.php:29` | Read |

### Medium and low

| # | Defect | Location | Proof |
|---|---|---|---|
| M1 | No page has like or request buttons, and the preferences page is not linked | `home.blade.php:78` | Read |
| M2 | Students can like unapproved properties. The request route has no status check either | `PropertyController.php:143,151` | Run (like) |
| M3 | Every repeated like sends another notification, and its in-app text says "requested" | `PropertyController.php:145`, `PropertyLiked.php:41` | Run |
| M4 | The edit form offers an image upload that is ignored, and edits are not validated | `LandlordController.php:75` | Read |
| M5 | Home page matching uses `school_location`, a column that does not exist | `PropertyController.php:24`, `StudentResource.php:31` | Read |
| M6 | `POST /whatsapp/webhook` calls a method that does not exist | `routes/web.php:13` | Run |
| M7 | Mail is sent during the request, so a slow mail server delays or fails likes and requests | `app/Notifications` | Read |
| M8 | Landlord emails and WhatsApp numbers are visible to anonymous visitors | `home.blade.php:80-92` | Read |
| M9 | CI uses Node 18, but Vite 7 requires 20.19 or later | `.github/workflows/laravel.yml:52` | Read |
| M10 | `.env` is readable by every account on the machine (mode 755) | `.env` | Read |
| M11 | All 26 existing tests pass, but none cover properties, requests, likes, Filament or WhatsApp | `tests/` | Run |

### Unused code

`Listing`, `ListingController`, `ListingSeeder` (which fails when run), `app/Http/Kernel.php`, `IsLandlord`, the app's own `EncryptCookies`, `Authenticate` and `VerifyCsrfToken`, `routes/api.php`, the landlord methods in `PropertyController`, `twilio/sdk`, and the views `welcome`, `student/likes`, `student/requests` and `student/profile`.

## 7. Current database

Taken from the migrations. I have not connected to the MySQL database, so it may differ.

```mermaid
erDiagram
    users ||--o{ properties : "owns (landlord_id)"
    users ||--o{ listings : "owns (landlord_id)"
    users ||--o{ property_requests : "makes (student_id)"
    users ||--o{ student_property_requests : "makes (student_id)"
    users ||--o{ student_property_likes : "likes (student_id)"
    properties ||--o{ property_requests : receives
    properties ||--o{ student_property_requests : receives
    properties ||--o{ student_property_likes : receives
    users ||--o{ notifications : "notifiable (polymorphic)"
    users |o--o{ sessions : "has (no FK)"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string school "nullable"
        string school_id "nullable, not a foreign key"
        enum role "student, landlord, admin"
        string phone "nullable"
        string whatsapp "nullable"
        string preferred_location "nullable"
        decimal budget_min "nullable"
        decimal budget_max "nullable"
        text preferences "nullable"
        string remember_token "nullable"
        timestamp created_at
        timestamp updated_at
    }
    properties {
        bigint id PK
        string title
        text description
        string location
        decimal price
        string image "nullable"
        enum status "pending, approved, rejected"
        bigint landlord_id FK
        timestamp created_at
        timestamp updated_at
    }
    listings {
        bigint id PK
        string title
        text decription "typo in migration"
        string location
        decimal price
        enum status "pending, approved, rejected"
        bigint landlord_id FK
        timestamp created_at
        timestamp updated_at
    }
    property_requests {
        bigint id PK
        bigint property_id FK
        bigint student_id FK
        enum status "pending, approved, rejected"
        timestamp created_at
        timestamp updated_at
    }
    student_property_requests {
        bigint id PK
        bigint student_id FK
        bigint property_id FK
        enum status "pending, approved, rejected"
        timestamp created_at
        timestamp updated_at
    }
    student_property_likes {
        bigint id PK
        bigint student_id FK
        bigint property_id FK
        timestamp created_at
        timestamp updated_at
    }
    notifications {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at "nullable"
        timestamp created_at
        timestamp updated_at
    }
    sessions {
        string id PK
        bigint user_id "nullable, indexed"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        int last_activity
    }
```

Laravel's own tables (`password_reset_tokens`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) have no relationships and are left out. All foreign keys shown as FK cascade on delete.

### Problems

1. `property_requests` and `student_property_requests` hold the same data. This causes defect C4.
2. `listings` duplicates `properties`, has a misspelled column, and is unused.
3. Likes and requests have no unique constraint, so duplicates are possible.
4. Contact messages have no table.
5. The code refers to `school_location`, which does not exist.

## 8. Development environment

| Item | Found | Needed |
|---|---|---|
| PHP | 8.4 CLI | 8.4; `php-fpm` is not on the path |
| PHP extensions | `gd`, `intl`, `zip`, `exif`, `pcntl` | Add `pdo_pgsql`, `redis`, `bcmath` |
| PostgreSQL | 17.12 running on port 5432, with `btree_gist` | PostGIS 3 is missing (available from apt) |
| Redis | Client only | Server |
| Containers | Podman, through the `docker` command | Not needed |
| Node | 20.20.2 | Fine for Vite 7 |
| Malware scanner | None | ClamAV, before document uploads go live |
| Disk | 23 GB free, 90% used | Free space when possible |

### Version support

| Component | In repo | Security support ends | Current |
|---|---|---|---|
| Laravel | 12.64.0 | 2027-02-24 | 13.48.0 |
| Filament | 3.3.54 | Not checked | 5.12.6 |
| Livewire | 3.8.2 | Not checked | 4.4.13 |
| PHP minimum | 8.2 | 2026-12-31 | 8.4 is supported to 2028-12-31 |

## 9. What to keep

| Keep | Replace | Remove |
|---|---|---|
| Laravel, Breeze auth flows and their 26 tests | Property, request and like tables, models and controllers | Everything listed under "Unused code" |
| Filament for platform administration | Filament resources for students, landlords and properties | `twilio/sdk` |
| Blade, Tailwind, Alpine and Vite | `role` column on `users` | |
| GitHub Actions workflow, updated | MySQL | |

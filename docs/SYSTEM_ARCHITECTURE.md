# System Architecture

**Status: proposed, awaiting review.** Reasons for each choice are in [DECISION_LOG.md](DECISION_LOG.md) (D1, D2 and so on).

## 1. Overview

One Laravel application, one PostgreSQL database, and clear module boundaries inside the code.

```mermaid
flowchart TB
    subgraph Clients
        PUB[Public site and student portal]
        PRO[Provider portal]
        INS[Institution workspace]
        ADM[Platform admin]
    end
    subgraph App[Laravel modular monolith]
        BL[Blade controllers]
        API[REST API /api/v1]
        FIL[Filament panel]
        ACT[Module actions: rules and transactions]
        POL[Policies and scoped permissions]
        AUD[Audit log]
    end
    subgraph Data
        PG[(PostgreSQL and PostGIS)]
        RD[(Redis: cache, queue)]
        S3[(Object storage: public and private buckets)]
    end
    subgraph Workers
        QW[Queue workers]
        SCH[Scheduler]
        AV[Malware scan]
    end
    PUB --> BL
    PUB -->|map search| API
    PRO --> BL
    INS --> BL
    ADM --> FIL
    BL --> ACT
    API --> ACT
    FIL --> ACT
    ACT --> POL
    ACT --> AUD
    ACT --> PG
    ACT --> RD
    ACT --> S3
    RD --> QW
    QW --> MAIL[Email, optional SMS]
    QW --> AV
    SCH --> ACT
```

Blade, the API and Filament all call the same **actions**, so each business rule is written and tested once.

## 2. Platform

| Part | Choice |
|---|---|
| Runtime | PHP 8.4, Laravel 13 (D1) |
| Database | PostgreSQL 17 with PostGIS 3 and `btree_gist` (D2) |
| Cache and queue | Redis |
| Platform admin | Filament 5 (D3) |
| Other portals | Blade and Tailwind; no JavaScript library until a page needs one (D21) |
| Maps | MapLibre or Leaflet; tile supplier is still open (Q9) |
| Files | S3-compatible storage; private files use short-lived signed links |
| Quality | PHPUnit, Pint, Larastan |

## 3. Modules

The brief lists 21 domains. I group them into 12 modules so that closely linked data stays together (D4). A module is created only when its milestone starts.

| Module | Covers | May depend on |
|---|---|---|
| Platform | Audit log, files, settings, currencies, locations | none |
| Identity | Users, sessions, MFA, consents, roles, permissions | Platform |
| Institutions | Institutions, campuses, partnerships, announcements | Identity |
| Providers | Organisations and their staff | Identity |
| Properties | Properties, buildings, floors, rooms, beds, amenities, endorsements | Providers, Institutions |
| Listings | Listings, charges, media, search, saved listings | Properties |
| Trust | Verification, reports, moderation, investigations | Properties, Listings |
| Messaging | Conversations, notifications, preferences, delivery log | Listings |
| Bookings | Applications, bookings, bed allocations | Listings, Properties |
| Tenancies | Tenancies, agreements, payments, maintenance, reviews | Bookings |
| Support | Tickets and disputes | Bookings, Tenancies |
| Commercial | Plans, subscriptions, invoices, promotions | Providers, Institutions |

Rules:
- A module calls another module's actions or listens to its events. It never writes to another module's tables.
- Dependencies point one way. An automated architecture test enforces this.
- Analytics reads from daily summary tables and owns no business data.

## 4. Project structure

```text
app/
  Modules/
    Bookings/
      Actions/        ReserveBeds.php, ConfirmBooking.php
      Enums/          BookingStatus.php
      Events/
      Http/           Controllers, Requests, Resources
      Models/
      Policies/
      routes/         web.php, api.php
      BookingsServiceProvider.php
    Identity/ ...
  Filament/           platform admin only
  Support/            small shared helpers, such as Money
database/migrations/  one ordered history for all modules
resources/views/
  components/         design system
  public/ student/ provider/ institution/
tests/
  Feature/<Module>/  Unit/<Module>/  Architecture/  Concurrency/
docs/
```

## 5. Organisations and data boundaries

- Every property belongs to an **organisation**. An individual landlord is an organisation with one member, so one code path serves a single room and a 500-bed operator (D5).
- A user receives a role for the platform, **or** one organisation, **or** one institution. One person can hold several.
- Queries start from the user's organisation or institution. Policies then check the record again.
- Cross-organisation access returns 404, so it does not reveal that the record exists.

## 6. Key designs

### No double booking
Beds are the bookable unit. Each reservation creates one row per bed in `bed_allocations` with a date range. PostgreSQL rejects overlapping active rows through an exclusion constraint, so this holds even if application code has a bug.

```mermaid
sequenceDiagram
    actor S1 as Student 1
    actor S2 as Student 2
    participant A as ReserveBeds
    participant DB as PostgreSQL
    S1->>A: Reserve last bed
    S2->>A: Reserve last bed
    A->>DB: Begin, lock bed row, release expired holds
    A->>DB: Insert allocation (student 1)
    DB-->>A: Committed
    A->>DB: Insert allocation (student 2)
    DB-->>A: Rejected, dates overlap
    A-->>S1: Held until the expiry time
    A-->>S2: No longer available
```

### Trust labels
Labels are calculated from records and never typed in by providers.

| Label | Shown only when |
|---|---|
| Campus Stay verified | A current, unexpired property verification exists **and** the provider is verified |
| Institution-operated, approved or recommended | That institution has recorded a current endorsement |
| Independently listed | None of the institutional endorsements exist |

### Location privacy
The exact point and address are private. The public sees a stored approximate point and a distance rounded to match. Exact details unlock after a confirmed booking. Map and distance queries use the approximate point, so repeated searches cannot reveal the real one.

### Money
Amounts are integers in minor units, stored with their currency (`USD`, `ZWG`). Totals are kept per currency. Reconciled payments cannot be edited; corrections are new reversing records.

### Files
Uploads are checked for type and size, scanned, and stay unavailable until clean. Identity documents use a separate private bucket, and every download is logged.

## 7. API

`/api/v1` starts with public reads: institutions, campuses, listing search and map results. Endpoints that change data are added when a real client such as a mobile app needs them (D6). All endpoints use pagination, rate limits, one error format and an OpenAPI description.

## 8. Environments

| Environment | Purpose | Data |
|---|---|---|
| Development | Your PC, with PostgreSQL, PostGIS and Redis installed directly | Seeded and labelled as test data |
| Testing | CI and local tests | Separate database; tests refuse to run on any other |
| Staging | Acceptance testing | Synthetic |
| Production | Live | Real, with tested backups |

Production target: a GetHost self-managed Cloud VPS running Ubuntu or Debian (D11). Backups there are an optional extra, so they must be ordered, and a second copy kept elsewhere. Their FAQ directs outgoing email to port 587 or 465 through an email service.

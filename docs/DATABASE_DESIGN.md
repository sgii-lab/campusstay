# Database Design

**Status: proposed, awaiting review.** PostgreSQL 17 with PostGIS. The existing schema is in [REPOSITORY_AUDIT.md](REPOSITORY_AUDIT.md).

## Conventions

- Every table has `id`, `created_at` and `updated_at`. The diagrams leave the timestamps out.
- Records with public links also have a random `public_id`, so web addresses cannot be guessed.
- Times are stored in UTC. Money is `amount_minor` plus `currency_code`.
- Foreign keys **restrict** deletion by default. Accounts are closed and anonymised, so history stays intact.
- Statuses are text columns with check constraints, matched by PHP enums.
- `*_events` tables are append-only histories.

Tables are created in the milestone that needs them, not all at once. Where a diagram links to a later table, that column arrives with the later table (for example `student_profiles.campus_id` in Milestone 2 and `reports.message_id` in Milestone 6). The exception is `organisations` and `institutions`: Milestone 1 creates minimal versions, because scoped roles depend on them.

## 1. Identity and platform (Milestone 1)

```mermaid
erDiagram
    users ||--o| student_profiles : has
    users ||--o{ consents : gives
    users ||--o{ role_assignments : holds
    roles ||--o{ role_assignments : "granted as"
    roles ||--o{ role_permissions : includes
    permissions ||--o{ role_permissions : "included in"
    roles ||--o{ invitations : offers
    organisations |o--o{ role_assignments : scopes
    institutions |o--o{ role_assignments : scopes
    users |o--o{ audit_logs : performs
    users ||--o{ files : uploads
    countries ||--o{ locations : contains
    locations |o--o{ locations : "parent of"
    campuses |o--o{ student_profiles : "attended by"

    users {
        bigint id PK
        string public_id UK
        string name
        string email UK
        string phone "nullable"
        string password
        string country_code FK
        date date_of_birth "nullable, see Q6"
        string status "active, suspended, closed"
        timestamptz email_verified_at "nullable"
        timestamptz phone_verified_at "nullable"
        timestamptz suspended_at "nullable"
        bigint suspended_by FK "nullable"
        text suspension_reason "nullable"
        text app_authentication_secret "nullable, encrypted"
        text app_authentication_recovery_codes "nullable, encrypted"
    }
    student_profiles {
        bigint id PK
        bigint user_id FK "unique"
        bigint campus_id FK "nullable"
        string programme "nullable"
        int year_of_study "nullable"
        bigint budget_max_minor "nullable"
        string currency_code FK "nullable"
        string preferred_room_type "nullable"
        date move_in_date "nullable"
        int occupants "nullable"
        jsonb preferences
        text emergency_contact "nullable, encrypted"
    }
    consents {
        bigint id PK
        bigint user_id FK
        string document "terms, privacy"
        string version
        timestamptz accepted_at
        timestamptz withdrawn_at "nullable"
    }
    roles {
        bigint id PK
        string key UK
        string scope "platform, organisation, institution"
    }
    permissions {
        bigint id PK
        string key UK
        boolean is_sensitive
    }
    role_permissions {
        bigint role_id PK,FK
        bigint permission_id PK,FK
    }
    role_assignments {
        bigint id PK
        bigint user_id FK
        bigint role_id FK
        bigint organisation_id FK "nullable"
        bigint institution_id FK "nullable"
        bigint granted_by FK
        timestamptz revoked_at "nullable"
    }
    invitations {
        bigint id PK
        string email
        bigint role_id FK
        bigint organisation_id FK "nullable"
        bigint institution_id FK "nullable"
        string token_hash UK
        timestamptz expires_at
        timestamptz accepted_at "nullable"
    }
    files {
        bigint id PK
        string public_id UK
        string disk
        string path
        string mime_type
        bigint size_bytes
        string sha256
        string visibility "public, private, restricted"
        string scan_status "pending, clean, infected"
        bigint uploaded_by FK
        date retain_until "nullable"
    }
    audit_logs {
        bigint id PK
        bigint actor_id FK "nullable"
        string action
        string subject_type
        bigint subject_id
        jsonb changes
        string ip_address "nullable"
        timestamptz occurred_at
    }
    countries {
        string code PK
        string name
        boolean is_active
    }
    currencies {
        string code PK
        string name
        int minor_units
        boolean is_active
    }
    locations {
        bigint id PK
        bigint parent_id FK "nullable"
        string country_code FK
        string type "province, city, suburb"
        string name
        string slug
    }
    system_settings {
        string key PK
        jsonb value
        bigint updated_by FK
    }
```

A check constraint makes each role assignment match its role's scope. `sessions`, `password_reset_tokens`, jobs and `notifications` are Laravel's standard tables.

## 2. Institutions and providers (Milestones 2 and 3)

```mermaid
erDiagram
    institutions ||--o{ campuses : has
    institutions ||--o{ institution_partnerships : holds
    institution_partnerships ||--o{ partnership_documents : includes
    institution_partnerships ||--o{ partnership_events : records
    institutions ||--o{ announcements : publishes
    institutions |o--o{ organisations : "operates residences as"
    files ||--o{ partnership_documents : stores

    institutions {
        bigint id PK
        string name UK
        string display_name
        string slug UK
        string type "university, polytechnic, teachers_college, technical_college, other"
        bigint location_id FK
        bigint logo_file_id FK "nullable"
        text description "nullable"
        string website "nullable"
        string contact_email "nullable"
        string contact_phone "nullable"
        string status "draft, published, archived"
    }
    campuses {
        bigint id PK
        bigint institution_id FK
        string name
        string slug
        string address "nullable"
        bigint location_id FK
        geography point
        text description "nullable"
        jsonb services
        string status "draft, published, archived"
    }
    institution_partnerships {
        bigint id PK
        bigint institution_id FK
        string level "directory, platform, enterprise"
        string status "applied, active, suspended, ended, declined"
        date starts_on "nullable"
        date ends_on "nullable"
        date renewal_on "nullable"
        bigint account_manager_id FK "nullable"
        text internal_notes "nullable"
    }
    partnership_documents {
        bigint id PK
        bigint partnership_id FK
        bigint file_id FK
        string type
    }
    partnership_events {
        bigint id PK
        bigint partnership_id FK
        bigint actor_id FK
        string event
        jsonb details
    }
    announcements {
        bigint id PK
        bigint institution_id FK
        bigint campus_id FK "nullable"
        string title
        text body
        timestamptz published_at "nullable"
        timestamptz expires_at "nullable"
    }
    organisations {
        bigint id PK
        string public_id UK
        string type "individual, business, institution"
        bigint institution_id FK "nullable"
        string name
        string slug UK
        text description "nullable"
        string contact_email
        string contact_phone "nullable"
        string status "active, suspended, closed"
    }
```

A partial unique index allows one active partnership per institution. Having a directory entry never implies partnership.

## 3. Properties and inventory (Milestone 3)

```mermaid
erDiagram
    organisations ||--o{ properties : owns
    properties ||--o{ buildings : contains
    buildings ||--o{ floors : contains
    floors ||--o{ rooms : contains
    rooms ||--o{ beds : contains
    beds ||--o{ bed_allocations : "reserved by"
    properties ||--o{ property_campuses : near
    campuses ||--o{ property_campuses : near
    properties ||--o{ property_endorsements : receives
    institutions ||--o{ property_endorsements : grants
    properties ||--o{ property_amenities : offers
    amenities ||--o{ property_amenities : "offered as"
    bookings |o--o{ bed_allocations : creates

    properties {
        bigint id PK
        string public_id UK
        bigint organisation_id FK
        string name
        string category
        text description
        bigint location_id FK
        text address_private
        geography point_private
        geography point_public "approximate"
        jsonb security_info
        string status "draft, active, suspended, archived"
    }
    buildings {
        bigint id PK
        bigint property_id FK
        string name
    }
    floors {
        bigint id PK
        bigint building_id FK
        string name
        int level
    }
    rooms {
        bigint id PK
        bigint floor_id FK
        string name
        string room_type
        boolean is_furnished
        string bathroom "private, shared"
        string kitchen "private, shared, none"
        decimal area_sqm "nullable"
        jsonb features
    }
    beds {
        bigint id PK
        bigint room_id FK
        string label
        string status "active, out_of_service"
    }
    bed_allocations {
        bigint id PK
        bigint bed_id FK
        bigint booking_id FK "nullable for blocks"
        daterange period
        string kind "booking, block"
        string status "held, confirmed, released"
        timestamptz expires_at "nullable"
    }
    amenities {
        bigint id PK
        string key UK
        string name
        string category
        boolean is_active
    }
    property_amenities {
        bigint id PK
        bigint property_id FK
        bigint amenity_id FK
        bigint room_id FK "nullable"
        timestamptz verified_at "nullable"
        bigint verified_by FK "nullable"
    }
    property_campuses {
        bigint property_id PK,FK
        bigint campus_id PK,FK
        int distance_m "straight line"
    }
    property_endorsements {
        bigint id PK
        bigint property_id FK
        bigint institution_id FK
        string type "operated, approved, recommended"
        bigint granted_by FK
        date expires_on "nullable"
        timestamptz revoked_at "nullable"
    }
```

The double-booking rule, enforced by the database:

```sql
ALTER TABLE bed_allocations ADD CONSTRAINT no_overlapping_allocations
  EXCLUDE USING gist (bed_id WITH =, period WITH &&)
  WHERE (status IN ('held', 'confirmed'));
```

A small landlord never sees buildings or floors. One default of each is created for them.

## 4. Marketplace (Milestone 4)

```mermaid
erDiagram
    properties ||--o{ listings : "advertised by"
    listings ||--o{ listing_beds : offers
    beds ||--o{ listing_beds : "offered in"
    listings ||--o{ listing_charges : costs
    listings ||--o{ listing_media : shows
    files ||--o{ listing_media : stores
    listings ||--o{ listing_events : records
    listings ||--o{ saved_listings : "saved as"
    users ||--o{ saved_listings : saves
    listings ||--o{ listing_daily_stats : "summarised in"

    listings {
        bigint id PK
        string public_id UK
        bigint property_id FK
        string title
        text description
        string let_as "per_bed, whole_unit"
        string status "draft, pending_review, published, paused, unavailable, rejected, suspended, archived"
        date available_from
        int min_stay_months "nullable"
        int max_stay_months "nullable"
        text conditions "nullable"
        timestamptz published_at "nullable"
    }
    listing_beds {
        bigint listing_id PK,FK
        bigint bed_id PK,FK
    }
    listing_charges {
        bigint id PK
        bigint listing_id FK
        string kind "rent, deposit, advance, utility, fee"
        string label
        bigint amount_minor "nullable if variable"
        string currency_code FK
        string frequency "once, weekly, monthly, semester, annual"
        boolean is_refundable
    }
    listing_media {
        bigint id PK
        bigint listing_id FK
        bigint file_id FK
        string kind "exterior, room, shared_area, video, floor_plan"
        string caption "nullable"
        int position
        string perceptual_hash "nullable"
    }
    listing_events {
        bigint id PK
        bigint listing_id FK
        bigint actor_id FK
        string from_status "nullable"
        string to_status
        text reason "nullable"
    }
    saved_listings {
        bigint user_id PK,FK
        bigint listing_id PK,FK
    }
    listing_daily_stats {
        bigint listing_id PK,FK
        date day PK
        int views
        int enquiries
    }
```

**"Occupied" is calculated, not stored.** A published listing with no free beds displays as occupied, so it cannot disagree with the inventory.

## 5. Trust (Milestone 5)

```mermaid
erDiagram
    organisations ||--o{ verifications : "provider check"
    properties |o--o{ verifications : "property check"
    verifications ||--o{ verification_documents : includes
    verifications ||--o{ verification_checks : performs
    verifications ||--o{ verification_events : records
    files ||--o{ verification_documents : stores
    users ||--o{ reports : submits
    investigations |o--o{ reports : groups
    investigations ||--o{ moderation_actions : "leads to"

    verifications {
        bigint id PK
        string subject "provider, property"
        bigint organisation_id FK
        bigint property_id FK "nullable"
        string status "pending, under_review, information_requested, verified, rejected, revoked"
        bigint assigned_to FK "nullable"
        bigint decided_by FK "nullable"
        text decision_reason "nullable"
        timestamptz decided_at "nullable"
        date expires_on "nullable"
    }
    verification_documents {
        bigint id PK
        bigint verification_id FK
        bigint file_id FK
        string type
    }
    verification_checks {
        bigint id PK
        bigint verification_id FK
        string check_key
        string result "pass, fail, not_applicable"
        bigint checked_by FK
        text notes "nullable"
    }
    verification_events {
        bigint id PK
        bigint verification_id FK
        bigint actor_id FK "nullable"
        string event
        jsonb details
    }
    reports {
        bigint id PK
        bigint reporter_id FK "nullable"
        bigint investigation_id FK "nullable"
        bigint listing_id FK "nullable"
        bigint organisation_id FK "nullable"
        bigint message_id FK "nullable"
        bigint review_id FK "nullable"
        string reason
        text details
        string status "open, triaged, closed"
    }
    investigations {
        bigint id PK
        bigint assigned_to FK "nullable"
        string status "open, resolved, dismissed"
        text summary
    }
    moderation_actions {
        bigint id PK
        bigint investigation_id FK "nullable"
        bigint actor_id FK
        string action "warn, suspend, reinstate, remove"
        string target_type
        bigint target_id
        text reason
    }
```

"Not submitted" means no row exists. "Expired" is calculated from `expires_on`, so a late scheduled job cannot leave an old badge showing.

## 6. Communication, applications and bookings (Milestone 6)

```mermaid
erDiagram
    users ||--o{ conversations : "starts as student"
    organisations ||--o{ conversations : receives
    listings |o--o{ conversations : about
    applications |o--o{ conversations : about
    conversations ||--o{ conversation_participants : includes
    users ||--o{ conversation_participants : joins
    conversations ||--o{ messages : contains
    messages ||--o{ message_attachments : carries
    files ||--o{ message_attachments : stores
    users ||--o{ user_blocks : creates
    users ||--o{ notification_preferences : sets
    users ||--o{ notification_deliveries : receives
    users ||--o{ applications : submits
    listings ||--o{ applications : receives
    applications ||--o{ application_documents : includes
    files ||--o{ application_documents : stores
    applications ||--o{ application_events : records
    applications |o--o{ bookings : "may lead to"
    listings ||--o{ bookings : for
    bookings ||--o{ booking_charges : freezes
    bookings ||--o{ booking_events : records

    conversations {
        bigint id PK
        string public_id UK
        bigint student_id FK
        bigint organisation_id FK
        bigint listing_id FK "nullable"
        bigint application_id FK "nullable"
    }
    conversation_participants {
        bigint conversation_id PK,FK
        bigint user_id PK,FK
        timestamptz last_read_at "nullable"
        timestamptz archived_at "nullable"
    }
    messages {
        bigint id PK
        bigint conversation_id FK
        bigint sender_id FK
        text body
        timestamptz hidden_at "nullable"
    }
    message_attachments {
        bigint message_id PK,FK
        bigint file_id PK,FK
    }
    user_blocks {
        bigint id PK
        bigint blocker_id FK
        bigint blocked_user_id FK "nullable"
        bigint blocked_organisation_id FK "nullable"
    }
    notification_preferences {
        bigint user_id PK,FK
        string event PK
        string channel PK
        boolean is_enabled
    }
    notification_deliveries {
        bigint id PK
        bigint user_id FK
        string event
        string channel
        string status "queued, sent, failed"
        int attempts
        text last_error "nullable"
    }
    applications {
        bigint id PK
        string public_id UK
        bigint student_id FK
        bigint listing_id FK
        bigint organisation_id FK
        string status "draft, submitted, under_review, information_requested, approved, rejected, withdrawn, expired"
        date move_in_on
        date move_out_on "nullable"
        int occupants
        text message "nullable"
        bigint decided_by FK "nullable"
        text decision_reason "nullable"
        timestamptz expires_at "nullable"
    }
    application_documents {
        bigint id PK
        bigint application_id FK
        bigint file_id FK
        string type
    }
    application_events {
        bigint id PK
        bigint application_id FK
        bigint actor_id FK "nullable"
        string event
        jsonb details
    }
    bookings {
        bigint id PK
        string public_id UK
        bigint application_id FK "nullable"
        bigint student_id FK
        bigint listing_id FK
        bigint organisation_id FK
        string status "requested, held, confirmed, cancelled, expired, completed, disputed"
        date starts_on
        date ends_on
        timestamptz hold_expires_at "nullable"
        text cancellation_reason "nullable"
    }
    booking_charges {
        bigint id PK
        bigint booking_id FK
        string kind
        string label
        bigint amount_minor "nullable if variable"
        string currency_code FK
        string frequency
    }
    booking_events {
        bigint id PK
        bigint booking_id FK
        bigint actor_id FK "nullable"
        string event
        jsonb details
    }
```

A partial unique index allows one open application per student and listing. `booking_charges` copies the price at booking time, so later listing edits cannot change an agreed price.

## 7. Support (Milestone 8)

```mermaid
erDiagram
    users ||--o{ support_tickets : opens
    support_tickets ||--o{ ticket_messages : contains
    support_tickets ||--o| disputes : "may become"
    bookings |o--o{ disputes : about
    payment_records |o--o{ disputes : about

    support_tickets {
        bigint id PK
        string reference UK
        bigint user_id FK
        string category
        string priority
        string subject
        text description
        bigint assigned_to FK "nullable"
        string status "open, waiting, resolved, closed"
        text resolution "nullable"
        timestamptz closed_at "nullable"
    }
    ticket_messages {
        bigint id PK
        bigint ticket_id FK
        bigint author_id FK
        text body
        boolean is_internal
        bigint file_id FK "nullable"
    }
    disputes {
        bigint id PK
        bigint ticket_id FK "unique"
        bigint booking_id FK "nullable"
        bigint payment_record_id FK "nullable"
        string status "open, resolved, withdrawn"
        text outcome "nullable"
    }
```

## 8. Tenancy, finance, reviews and commercial (Milestone 9)

```mermaid
erDiagram
    bookings ||--o| tenancies : becomes
    tenancies ||--o{ tenancy_documents : holds
    files ||--o{ tenancy_documents : stores
    tenancies ||--o{ tenancy_charges : owes
    tenancies ||--o{ payment_records : receives
    payment_records ||--o{ payment_allocations : "split into"
    tenancy_charges ||--o{ payment_allocations : "settled by"
    payment_records ||--o{ refunds : "returned by"
    tenancies ||--o{ maintenance_requests : raises
    tenancies ||--o| reviews : earns
    reviews ||--o| review_responses : answered
    subscription_plans ||--o{ plan_prices : costs
    subscription_plans ||--o{ plan_features : grants
    plan_prices ||--o{ subscriptions : "bought as"
    organisations |o--o{ subscriptions : holds
    institutions |o--o{ subscriptions : holds
    subscriptions ||--o{ invoices : bills
    listings ||--o{ listing_promotions : "boosted by"

    tenancies {
        bigint id PK
        bigint booking_id FK "unique"
        bigint student_id FK
        bigint organisation_id FK
        string status "upcoming, active, ended, terminated"
        date starts_on
        date ends_on
    }
    tenancy_documents {
        bigint id PK
        bigint tenancy_id FK
        bigint file_id FK
        string type "agreement, receipt, inspection, other"
        int version
    }
    tenancy_charges {
        bigint id PK
        bigint tenancy_id FK
        string kind
        date due_on
        bigint amount_minor
        string currency_code FK
    }
    payment_records {
        bigint id PK
        bigint tenancy_id FK
        bigint amount_minor
        string currency_code FK
        string method
        string reference
        date received_on
        string status "recorded, reconciled, disputed, reversed"
        bigint recorded_by FK
        bigint reconciled_by FK "nullable"
        bigint reverses_id FK "nullable"
        string idempotency_key UK
    }
    payment_allocations {
        bigint payment_record_id PK,FK
        bigint tenancy_charge_id PK,FK
        bigint amount_minor
    }
    refunds {
        bigint id PK
        bigint payment_record_id FK
        bigint amount_minor
        string status
        text reason
    }
    maintenance_requests {
        bigint id PK
        bigint tenancy_id FK
        bigint room_id FK
        string category
        string priority
        text description
        bigint assigned_to FK "nullable"
        string status "open, in_progress, resolved, closed"
    }
    reviews {
        bigint id PK
        bigint tenancy_id FK "unique"
        int overall
        jsonb category_ratings
        text body
        string status "published, hidden, under_review"
    }
    review_responses {
        bigint id PK
        bigint review_id FK "unique"
        bigint author_id FK
        text body
    }
    subscription_plans {
        bigint id PK
        string key UK
        string name
        string audience "provider, institution"
        boolean is_active
    }
    plan_prices {
        bigint id PK
        bigint plan_id FK
        bigint amount_minor
        string currency_code FK
        string interval
    }
    plan_features {
        bigint plan_id PK,FK
        string feature PK
        jsonb value
    }
    subscriptions {
        bigint id PK
        bigint plan_price_id FK
        bigint organisation_id FK "nullable"
        bigint institution_id FK "nullable"
        string status
        timestamptz current_period_end
    }
    invoices {
        bigint id PK
        bigint subscription_id FK
        string number UK
        bigint amount_minor
        string currency_code FK
        string status
        date due_on
    }
    listing_promotions {
        bigint id PK
        bigint listing_id FK
        timestamptz starts_at
        timestamptz ends_at
        string label
    }
```

A database trigger blocks changes to a payment once it is reconciled. One review per tenancy prevents duplicates and proves the stay.

## 9. Differences from the brief's table list

| Brief | Here | Reason |
|---|---|---|
| `user_roles`, `institution_users`, `organisation_users` | `role_assignments` | One place decides who can do what |
| `provider_profiles` | Columns on `organisations` | Each provider has exactly one profile |
| `availability_periods` | `bed_allocations` | One source for what is free |
| `listing_amenities` | `property_amenities` | Amenities belong to the place, not the advert |
| `listing_images` | `listing_media` | Also covers video and floor plans |
| `attachments` | `files` plus link tables | One place for scanning and access rules |
| `tenancy_records`, `rental_agreements` | `tenancies`, `tenancy_documents` | Agreements are versioned documents |

## 10. Main indexes

- Spatial (GiST): `campuses.point`, `properties.point_public`.
- Listings: `(status, published_at)`, `(property_id)`.
- Charges: `(kind, currency_code, amount_minor)` for price filters.
- Every foreign key, and `(organisation_id, status)` on applications and bookings.
- Audit log: `(subject_type, subject_id)` and `(actor_id, occurred_at)`.

## 11. Existing data

The MySQL database stays untouched. If it holds real users or properties, a one-off import copies them in. Imported landlords become organisations, and imported properties return as drafts because they have no rooms, beds or coordinates.

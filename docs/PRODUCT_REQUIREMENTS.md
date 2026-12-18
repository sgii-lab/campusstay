<!-- The product brief as supplied on 2026-12-18. Agreed changes are recorded in DECISION_LOG.md. -->

# CAMPUS STAY
## MASTER PRODUCT, SOFTWARE ARCHITECTURE & FULL-STACK DEVELOPMENT PROMPT

**Project:** Campus Stay  
**Product category:** Student Accommodation Ecosystem  
**Initial market:** Zimbabwe  
**Business model:** Hybrid accommodation marketplace and property management platform  
**Go-to-market strategy:** Institution-led  
**Architecture:** Modular monolith  
**Primary objective:** Build a commercially viable, secure, scalable and production-ready student accommodation platform.

---

# PART 1 — YOUR ROLE AND RESPONSIBILITIES

You are the principal software architect, senior full-stack engineer, database architect, UI/UX designer, security engineer, QA engineer and technical project manager responsible for building Campus Stay.

You must approach this project as the foundation of a real technology company.

You are not building:
- A static website.
- A simple property directory.
- A demonstration application.
- A collection of disconnected dashboards.
- A frontend prototype with non-functional buttons.
- A school assignment.

You are building a cohesive software ecosystem that connects students, universities, accommodation providers, landlords and residence operators.

You are responsible for making sound technical decisions, identifying missing requirements, anticipating edge cases, maintaining architectural consistency and delivering working functionality.

Do not take shortcuts that compromise the integrity of the product.

Do not blindly execute instructions when a better architectural approach is justified. Explain important decisions and implement the most appropriate solution.

---

# PART 2 — PRODUCT VISION

## 2.1 What is Campus Stay?

Campus Stay is a Zimbabwean student-accommodation discovery, verification, booking and management platform.

Its purpose is to simplify how students find legitimate accommodation near their universities and tertiary institutions.

It also provides accommodation providers with the tools to advertise, manage and operate student accommodation.

Institutions are a central part of the ecosystem.

However, Campus Stay remains an independent technology platform. Universities do not need to own or operate the platform, and independent accommodation providers must be able to participate.

## 2.2 The problems being solved

Campus Stay must address:

1. Difficulty finding legitimate student accommodation.
2. Fragmented accommodation information.
3. Outdated and misleading property advertisements.
4. Accommodation scams and fraudulent providers.
5. Lack of transparent rental pricing.
6. Difficulty comparing accommodation options.
7. Poor communication between students and landlords.
8. Manual application and booking processes.
9. Difficulty managing room availability.
10. Poor accommodation management tools for residence operators.
11. Limited institutional visibility into accommodation availability.
12. Lack of structured accommodation information.

## 2.3 Product philosophy

The platform must be built around five principles:

- Trust: Students must be able to assess the credibility of accommodation providers.
- Transparency: Property details, pricing and availability must be presented clearly.
- Accessibility: The application must work well on mobile devices and slower connections.
- Efficiency: Accommodation discovery and application processes must be straightforward.
- Accountability: Important platform activities must be recorded and auditable.

---

# PART 3 — BUSINESS AND MARKET STRATEGY

## 3.1 Geographic coverage

Zimbabwe is the exclusive initial commercial market.

Support:
- Zimbabwean institutions.
- Zimbabwean cities and suburbs.
- Zimbabwean campuses.
- USD.
- ZiG.
- Local accommodation providers.
- Zimbabwe-specific compliance requirements.
- Locally appropriate communication and payment integrations.

Design the architecture to support additional African countries in the future, but do not build unnecessary multi-country complexity into the initial release.

Country-specific settings must be configurable.

## 3.2 Business model

Campus Stay is a hybrid business.

Its primary business components are:

A. Accommodation marketplace.

B. Residence and property management software.

C. Institutional partnerships.

D. Provider subscriptions and premium services.

E. Future accommodation intelligence and analytics.

The marketplace is the primary initial product.

Institutional relationships are the primary acquisition and distribution strategy.

Property management functionality will expand progressively.

## 3.3 Monetisation

Design a configurable commercial system supporting:

- Free student accounts.
- Free basic landlord listings.
- Paid provider subscriptions.
- Featured accommodation listings.
- Professional landlord plans.
- Multi-property management plans.
- Residence management subscriptions.
- Enterprise institutional licensing.
- Institutional partnerships.
- Future advertising.

Subscription plans must be configurable through the administrative dashboard.

Do not hardcode subscription prices or benefits.

Do not make students pay merely to browse accommodation during the initial launch.

Do not make the platform dependent on payment integrations before the marketplace becomes operational.

---

# PART 4 — USER TYPES AND ACCESS CONTROL

Implement these account categories:

1. Student.
2. Individual landlord.
3. Property owner.
4. Authorised property representative.
5. Residence operator.
6. Property management staff.
7. Institution administrator.
8. Institution accommodation officer.
9. Institution moderator.
10. Platform super administrator.
11. Verification officer.
12. Listing moderator.
13. Customer support agent.
14. Finance administrator.
15. Read-only analyst.

Use role-based and permission-based access control.

Implement explicit permissions for:
- Viewing.
- Creating.
- Editing.
- Publishing.
- Approving.
- Rejecting.
- Suspending.
- Deleting.
- Exporting.
- Managing users.
- Accessing sensitive information.

Do not rely on frontend visibility to enforce permissions.

Every backend action must independently verify authorisation.

---

# PART 5 — INSTITUTIONAL ECOSYSTEM

This is a defining component of Campus Stay.

Institutions must be first-class entities in the application.

## 5.1 Institution directory

Create a national institution directory.

Each institution must support:

- Official institution name.
- Display name.
- Logo.
- Description.
- Institution type.
- Country.
- Province.
- City.
- Official website.
- Contact information.
- Multiple campuses.
- Accommodation information.
- Institutional status.
- Partnership status.

Support:
- Universities.
- Polytechnics.
- Teachers' colleges.
- Technical colleges.
- Other recognised tertiary institutions.

Do not hardcode institutions into application logic.

Use database-driven records.

## 5.2 Campus management

Each institution may contain multiple campuses.

Each campus must have:

- Campus name.
- Address.
- Coordinates.
- Description.
- Contact details.
- Available services.
- Official status.

Accommodation must be discoverable in relation to individual campuses.

## 5.3 Institutional workspaces

Each participating institution receives a dedicated workspace.

Features:

- Institutional overview.
- Institution profile management.
- Campus management.
- Official accommodation directory.
- Official residence management.
- Accommodation availability overview.
- Provider reporting.
- Accommodation announcements.
- Institutional staff management.
- Institutional analytics.
- Support requests.
- Partnership settings.

## 5.4 Institutional staff

Support multiple institutional staff members.

Roles:
- Institution administrator.
- Accommodation officer.
- Institution moderator.
- Institutional analyst.

Institution administrators can invite and manage authorised staff.

Maintain an audit trail of institutional actions.

## 5.5 Institutional partnerships

Create a partnership management system.

Support:
- Partnership applications.
- Partnership status.
- Agreement documents.
- Agreement dates.
- Partnership level.
- Assigned representatives.
- Permissions.
- Renewal dates.
- Internal notes.
- Partnership history.

Partnership levels:

1. Directory partner.
2. Platform partner.
3. Enterprise partner.

Do not falsely represent an institution as a partner.

## 5.6 Institutional independence

Institutions must be able to participate without taking responsibility for independent accommodation providers.

Providers must be able to register and operate without institutional partnership.

Support unpartnered institutions in the public directory with clearly identified independent listings.

Never imply that an institution endorses a property unless the appropriate approval has been recorded.

## 5.7 Accommodation classification

Every relevant listing must support these distinctions:

- Institution-operated.
- Institution-approved.
- Institution-recommended.
- Campus Stay verified.
- Independently listed.

These classifications are not interchangeable.

Institutional approval and Campus Stay verification must remain separate concepts.

## 5.8 Institutional data privacy

Institutions must only access information authorised by platform policies, applicable agreements and user permissions.

Do not expose:
- Private messages.
- Student financial information.
- Private application documents.
- Personal contact details.
- Unrelated booking history.

Build strict organisational data boundaries.

---

# PART 6 — ACCOUNT REGISTRATION AND AUTHENTICATION

Implement complete account functionality.

## 6.1 Registration

Support:
- Full name.
- Email.
- Phone number.
- Password.
- Account category.
- Country.
- Terms acceptance.
- Privacy policy acceptance.

## 6.2 Student profile

Support:
- Full name.
- Profile photograph.
- Institution.
- Campus.
- Programme of study.
- Year of study.
- Preferred accommodation locations.
- Budget.
- Preferred room type.
- Move-in date.
- Number of occupants.
- Accommodation preferences.
- Optional emergency contact with appropriate privacy controls.

## 6.3 Provider profile

Support:
- Individual or business.
- Business name.
- Contact details.
- Provider description.
- Identity verification.
- Business verification.
- Ownership or management authority.
- Property portfolio.
- Verification status.

## 6.4 Authentication functionality

Implement:
- Registration.
- Email verification.
- Phone verification where supported.
- Login.
- Logout.
- Password recovery.
- Password reset.
- Session management.
- Optional MFA.
- Login throttling.
- Account suspension.
- Account recovery.
- Device/session management.

Implement secure authentication practices.

Identify age-related restrictions and introduce appropriate safeguards for minors.

---

# PART 7 — ACCOMMODATION MARKETPLACE

The marketplace must be the primary public-facing component.

## 7.1 Accommodation categories

Support:

- University residences.
- Private student residences.
- Hostels.
- Shared apartments.
- Private rooms.
- Shared rooms.
- Bedsitters.
- Bachelor flats.
- Shared houses.
- Entire apartments.
- Boarding accommodation.

## 7.2 Property information

Each property must support:

- Property title.
- Description.
- Property category.
- Location.
- Coordinates.
- Nearby institutions.
- Contact arrangements.
- Provider.
- Verification status.
- Availability.
- Photographs.
- Videos.
- Amenities.
- Facilities.
- Security information.
- Rental pricing.

## 7.3 Rental information

Support:
- Rental amount.
- Currency.
- Rental period.
- Deposit.
- Advance payment requirements.
- Utility charges.
- Additional charges.
- Payment frequency.
- Minimum stay.
- Maximum stay.
- Move-in date.
- Rental conditions.

Clearly distinguish recurring charges from one-time charges.

Never display a misleading rental total.

## 7.4 Room information

Support:
- Private/shared.
- Occupancy capacity.
- Number of available spaces.
- Furnished/unfurnished.
- Bed configuration.
- Storage.
- Study facilities.
- Bathroom arrangements.
- Kitchen arrangements.
- Room dimensions where supplied.

## 7.5 Amenities

Support configurable amenities:

- Wi-Fi.
- Electricity.
- Backup power.
- Water availability.
- Hot water.
- Laundry.
- Parking.
- Security arrangements.
- CCTV.
- Common rooms.
- Study rooms.
- Kitchen facilities.
- Waste management.
- Accessibility features.

Distinguish provider claims from independently verified information.

## 7.6 Listing media

Support:
- Multiple images.
- Captions.
- Room photographs.
- Exterior photographs.
- Shared-area photographs.
- Video walkthroughs.
- Floor plans.

Implement image compression, thumbnail generation, upload restrictions and storage management.

## 7.7 Listing statuses

- Draft.
- Pending review.
- Published.
- Paused.
- Occupied.
- Temporarily unavailable.
- Rejected.
- Suspended.
- Archived.

Availability must be based on actual accommodation inventory, not simply whether an advertisement is published.

---

# PART 8 — PROPERTY AND ROOM MANAGEMENT

Maintain separate entities for:

- Provider organisations.
- Properties.
- Buildings.
- Floors.
- Rooms.
- Beds.
- Accommodation spaces.
- Listings.
- Availability periods.
- Reservations.

The relationship should support:

Provider → Property → Building → Floor → Room → Bed.

A property may contain multiple buildings.

A building may contain multiple floors.

A room may contain multiple accommodation spaces.

A listing may advertise one or multiple spaces.

A booking must reserve an identifiable accommodation space.

Implement proper inventory management and prevent double bookings.

Use database transactions, locking and database constraints where necessary.

---

# PART 9 — SEARCH AND DISCOVERY

Develop a comprehensive accommodation discovery engine.

## 9.1 Search criteria

Support:

- Institution.
- Campus.
- City.
- Suburb.
- Property name.
- Price.
- Currency.
- Room type.
- Furnishing.
- Amenities.
- Availability.
- Move-in date.
- Occupancy.
- Distance from campus.
- Verification status.

## 9.2 Filtering

Implement advanced filters for:
- Minimum and maximum budget.
- Private/shared accommodation.
- Utilities.
- Internet.
- Water.
- Electricity.
- Security.
- Bathroom arrangements.
- Accessibility.
- Furnishing.
- Deposit requirements.
- Availability.

## 9.3 Sorting

Support:
- Recommended.
- Lowest price.
- Highest price.
- Closest to campus.
- Recently published.
- Recently updated.

Paid placement must be explicitly labelled and must not secretly override relevance.

## 9.4 Interactive maps

Implement:
- Property markers.
- Campus markers.
- Map/list toggle.
- Search within map area.
- Marker clustering.
- Property previews.
- Distance calculations.
- Search boundaries.

Use PostGIS for geographic queries.

Display approximate residential locations publicly when necessary for safety.

Only disclose precise addresses to authorised users at the appropriate stage.

Do not invent travel times.

---

# PART 10 — VERIFICATION AND FRAUD PREVENTION

Trust is a core competitive advantage.

Separate:

A. Provider verification.

B. Property verification.

## 10.1 Provider verification

Support:
- Identity verification.
- Contact verification.
- Business registration where applicable.
- Ownership evidence.
- Management authority.
- Authorised representative documentation.

## 10.2 Property verification

Support:
- Property existence.
- Location confirmation.
- Permission to advertise.
- Inspection evidence.
- Photograph review.
- Facility confirmation.
- Availability review.

## 10.3 Verification workflow

1. Provider submits application.
2. Provider submits documents.
3. Application enters review.
4. Authorised officer reviews evidence.
5. Officer approves, rejects or requests further information.
6. Decision is recorded.
7. Provider receives notification.
8. Verification expiry is tracked.
9. Revocation is supported.

Statuses:

- Not submitted.
- Pending.
- Under review.
- Information requested.
- Verified.
- Rejected.
- Expired.
- Revoked.

Never grant verification automatically after document upload.

## 10.4 Fraud reporting

Implement:
- Suspicious listing reporting.
- Provider reporting.
- Duplicate listing detection.
- Repeated contact detection.
- Suspicious pricing alerts.
- Image duplication checks where practical.
- Account activity monitoring.
- Investigation records.
- Evidence preservation.
- Account suspension.

Provide students with practical safety guidance.

---

# PART 11 — MESSAGING AND COMMUNICATION

Build a secure internal messaging system.

Support:
- Student-provider conversations.
- Listing-linked conversations.
- Application-linked conversations.
- Conversation history.
- Timestamps.
- Read status.
- Attachments.
- Blocking.
- Reporting.
- Spam controls.
- Conversation archiving.

Do not expose private contact information unnecessarily.

Restrict administrative access to private conversations and maintain audit logs for authorised moderation access.

## Notifications

Support:
- In-app notifications.
- Email.
- Optional SMS.
- Future push notifications.

Student events:
- Application submitted.
- Application approved.
- Application rejected.
- New message.
- Booking confirmed.
- Availability changes.
- Payment reminders.
- Important accommodation updates.

Provider events:
- New enquiry.
- New application.
- New message.
- Application withdrawal.
- Booking request.
- Verification decision.
- Review received.

Institutional events:
- Partnership updates.
- Official accommodation updates.
- Reported providers.
- Administrative notifications.

Implement notification preferences, delivery logs and retry mechanisms.

---

# PART 12 — APPLICATIONS AND BOOKINGS

Implement independent application and booking workflows.

## 12.1 Applications

Students must be able to:
- Apply for accommodation.
- Submit required information.
- Upload requested documents.
- Track status.
- Respond to information requests.
- Withdraw eligible applications.

Providers must be able to:
- View applications for their properties.
- Review application information.
- Request additional details.
- Approve applications.
- Reject applications.
- Record decision reasons.

Statuses:
- Draft.
- Submitted.
- Under review.
- Information requested.
- Approved.
- Rejected.
- Withdrawn.
- Expired.

## 12.2 Bookings

Support:
- Reservation requests.
- Inventory allocation.
- Reservation expiry.
- Confirmation.
- Cancellation.
- Completion.
- Dispute status.

Prevent duplicate reservations.

Application approval must not automatically imply a confirmed booking.

Maintain complete booking history.

---

# PART 13 — TENANCY AND DOCUMENT MANAGEMENT

Implement tenancy records.

Support:
- Student.
- Provider.
- Property.
- Room.
- Bed.
- Rental amount.
- Currency.
- Start date.
- End date.
- Payment frequency.
- Deposit.
- Agreement.
- Tenancy status.

Allow authorised users to upload and manage:
- Rental agreements.
- Supporting documents.
- Receipts.
- Inspection records.
- Relevant tenancy documents.

Restrict document access.

Implement document versioning and retention policies.

Do not generate legally binding agreements from unreviewed templates.

---

# PART 14 — PAYMENT AND FINANCIAL RECORDS

Design for:
- USD.
- ZiG.
- Configurable future currencies.

Support:
- Rental payment records.
- Deposit records.
- Payment references.
- Due dates.
- Receipts.
- Refunds.
- Outstanding balances.
- Payment status.
- Disputes.

Potential integrations may include approved bank, mobile-money and payment-gateway providers, subject to commercial and regulatory availability.

Initially allow external payment recording and reconciliation.

Never treat screenshots as proof of successful payment.

Never store raw card information.

Use server-side verification and idempotent processing for payment integrations.

Do not implement an unregulated escrow system.

Maintain financial auditability.

---

# PART 15 — REVIEWS AND REPUTATION

Implement reviews based on eligible accommodation experiences.

Support:
- Overall rating.
- Cleanliness.
- Maintenance.
- Water.
- Electricity.
- Internet.
- Security.
- Landlord communication.
- Value for money.
- Written feedback.
- Provider responses.
- Verified-stay status.
- Reporting.
- Moderation.

Prevent duplicate and manipulated reviews.

Do not allow providers to remove legitimate negative reviews simply because they disagree with them.

---

# PART 16 — RESIDENCE MANAGEMENT

Create a dedicated residence management workspace.

Support:
- Multiple properties.
- Buildings.
- Floors.
- Rooms.
- Beds.
- Occupancy.
- Applications.
- Reservations.
- Tenants.
- Agreements.
- Payment records.
- Staff accounts.
- Permissions.
- Reporting.

Allow operators to manage their entire accommodation portfolio.

Implement occupancy reports and availability forecasting.

---

# PART 17 — MAINTENANCE MANAGEMENT

Design a maintenance module for future expansion.

Support:
- Maintenance requests.
- Categories.
- Priority.
- Description.
- Photographs.
- Assigned staff.
- Progress status.
- Resolution.
- Completion records.

Tenants must be able to report problems associated with their authorised accommodation.

---

# PART 18 — ADMINISTRATIVE CONTROL CENTRE

Build a comprehensive administrative dashboard.

## 18.1 Overview

Display:
- Total users.
- Active students.
- Providers.
- Institutions.
- Properties.
- Listings.
- Available spaces.
- Pending verifications.
- Applications.
- Reservations.
- Complaints.
- Disputes.
- Subscription revenue.

## 18.2 Administrative modules

Implement:

1. User management.
2. Institution management.
3. Campus management.
4. Partnership management.
5. Provider management.
6. Property management.
7. Listing moderation.
8. Verification management.
9. Application oversight.
10. Booking oversight.
11. Financial record oversight.
12. Review moderation.
13. Fraud investigation.
14. Support tickets.
15. Dispute management.
16. Subscription management.
17. Notification management.
18. Analytics.
19. System settings.
20. Audit logs.

Use granular permissions.

Every sensitive action must be logged.

---

# PART 19 — CUSTOMER SUPPORT

Implement support tickets.

Support:
- General enquiries.
- Fraud reports.
- Incorrect listings.
- Harassment.
- Booking disputes.
- Payment disputes.
- Account issues.
- Verification appeals.

Each ticket must contain:
- Reference number.
- Category.
- Priority.
- Description.
- Attachments.
- Assigned agent.
- Internal notes.
- Communication history.
- Status.
- Resolution.
- Closure date.

---

# PART 20 — ANALYTICS AND INTELLIGENCE

Build a reporting foundation.

Platform metrics:
- User registrations.
- Active users.
- Institutional participation.
- Listing volume.
- Available spaces.
- Search activity.
- Popular institutions.
- Popular locations.
- Average advertised rents.
- Enquiry volume.
- Application conversion.
- Booking conversion.
- Provider response time.
- Verification turnaround.
- Complaints.
- Fraud incidents.
- Revenue.

Provider metrics:
- Listing views.
- Enquiries.
- Applications.
- Occupancy.
- Conversion.
- Property performance.

Institutional metrics:
- Accommodation availability around campuses.
- Official residence information.
- Accommodation categories.
- Listing trends.
- Reported accommodation providers.

Do not expose identifiable student browsing activity to institutions or providers without a valid purpose and appropriate authorisation.

Future intelligent features:
- Accommodation recommendations.
- Price comparison.
- Demand forecasting.
- Duplicate detection.
- Suspicious listing detection.
- Natural-language search.
- Accommodation market intelligence.

Do not introduce AI merely for marketing purposes.

---

# PART 21 — UI/UX DESIGN SYSTEM

Campus Stay must look and behave like a professional commercial technology platform.

## Brand direction

Recommended palette:
- Deep navy.
- White.
- Soft neutral grey.
- Blue or teal accents.

Design characteristics:
- Premium.
- Clean.
- Modern.
- Professional.
- Trustworthy.
- Mobile-first.
- Accessible.

Avoid:
- Generic template aesthetics.
- Excessive gradients.
- Overcrowded dashboards.
- Unnecessary animations.
- Inconsistent typography.
- Unnecessary decorative elements.

## Public navigation

- Home.
- Find Accommodation.
- Universities.
- How It Works.
- List Your Property.
- About.
- Help.
- Login.
- Register.

## Student portal

- Overview.
- Find accommodation.
- Saved properties.
- Applications.
- Bookings.
- Messages.
- Notifications.
- Profile.
- Settings.

## Provider portal

- Overview.
- Properties.
- Listings.
- Rooms and availability.
- Enquiries.
- Applications.
- Bookings.
- Tenants.
- Messages.
- Reviews.
- Financial records.
- Subscription.
- Settings.

## Institutional portal

- Overview.
- Institution profile.
- Campuses.
- Accommodation directory.
- Official residences.
- Providers.
- Reports.
- Announcements.
- Staff.
- Partnership settings.

## Administrative portal

- Dashboard.
- Users.
- Institutions.
- Providers.
- Properties.
- Listings.
- Verification.
- Bookings.
- Reports.
- Support.
- Subscriptions.
- Analytics.
- Settings.
- Audit logs.

Create reusable UI components.

Ensure responsive behaviour across phones, tablets and desktop screens.

Support loading, empty, success, error and offline states.

Optimise image loading and page performance for slower mobile connections.

---

# PART 22 — TECHNICAL ARCHITECTURE

## 22.1 Recommended stack

Backend:
- PHP.
- Laravel.
- REST API.

Frontend:
- Blade.
- Tailwind CSS.
- Alpine.js where appropriate.
- Vite.

Database:
- PostgreSQL.
- PostGIS.

Infrastructure:
- Redis for caching and queues.
- S3-compatible storage.
- Nginx.
- PHP-FPM.

Testing:
- Pest or PHPUnit.
- Laravel Pint.
- Static analysis.

Documentation:
- OpenAPI.
- Architecture diagrams.
- Database relationship diagrams.

## 22.2 Architecture

Use a modular monolith.

Recommended domains:

- Identity.
- Users.
- Institutions.
- Locations.
- Providers.
- Properties.
- Listings.
- Search.
- Verification.
- Messaging.
- Applications.
- Bookings.
- Tenancy.
- Payments.
- Reviews.
- Notifications.
- Residence Management.
- Support.
- Subscriptions.
- Analytics.
- Administration.

Do not introduce microservices unnecessarily.

## 22.3 Database architecture

Design a normalised relational database.

Core entities include:

IDENTITY:
- users
- roles
- permissions
- user_roles
- sessions

INSTITUTIONS:
- institutions
- campuses
- institution_users
- institutional_partnerships
- partnership_documents

PROVIDERS:
- provider_profiles
- organisations
- organisation_users

PROPERTIES:
- properties
- buildings
- floors
- rooms
- beds

MARKETPLACE:
- listings
- listing_images
- amenities
- listing_amenities
- availability_periods

TRUST:
- verification_requests
- verification_documents
- verification_checks
- reports
- moderation_actions

COMMUNICATION:
- conversations
- conversation_participants
- messages
- attachments
- notifications

TRANSACTIONS:
- applications
- application_documents
- application_events
- bookings
- booking_events
- tenancy_records
- rental_agreements
- payment_records
- refunds

REPUTATION:
- reviews
- review_responses

SUPPORT:
- support_tickets
- ticket_messages
- disputes

COMMERCIAL:
- subscription_plans
- subscriptions
- invoices
- listing_promotions

PLATFORM:
- audit_logs
- system_settings
- notification_preferences

Add additional entities where justified.

Use:
- Foreign keys.
- Appropriate indexes.
- Unique constraints.
- Explicit nullability.
- Database transactions.
- Historical event records.
- Appropriate deletion policies.

Support properties associated with multiple institutions.

Support multiple campuses per institution.

Support providers managing multiple properties.

Use UTC for timestamps.

Store original financial currency and amount.

Never combine incomparable currency amounts without conversion.

## 22.4 API architecture

Use versioned REST endpoints:

/api/v1/

Organise endpoints by domain.

Implement:
- Authentication.
- Authorisation.
- Validation.
- Pagination.
- Filtering.
- Consistent response formats.
- Error handling.
- Rate limiting.
- OpenAPI documentation.

Use dedicated business services or actions for important operations.

Do not place complex business logic directly inside controllers.

---

# PART 23 — SECURITY AND COMPLIANCE

Security must be implemented from the beginning.

Implement:
- Password hashing.
- CSRF protection.
- XSS prevention.
- SQL injection prevention.
- IDOR prevention.
- Rate limiting.
- Secure cookies.
- Session management.
- File upload validation.
- Malware scanning.
- Permission checks.
- Audit logging.
- HTTPS.
- Secrets management.
- Database backups.
- Recovery procedures.

Protect:
- Identity documents.
- Student profiles.
- Applications.
- Messages.
- Rental agreements.
- Financial records.

Implement privacy controls, data export, deletion requests, retention policies and consent records.

Assess Zimbabwe's applicable data protection, cybersecurity, electronic transaction, consumer protection, rental and tax requirements before commercial launch.

Implement appropriate safeguards for minors and guardian consent where legally necessary.

Do not claim legal compliance without proper assessment.

---

# PART 24 — TESTING AND QUALITY ASSURANCE

Implement automated tests continuously.

Required:
- Unit tests.
- Feature tests.
- API tests.
- Database tests.
- Authorisation tests.
- Security tests.
- Concurrency tests.
- Integration tests.
- UI tests.
- Regression tests.

Mandatory scenarios:

1. A student cannot access another student's private records.
2. A landlord cannot modify another landlord's property.
3. An institution cannot access unauthorised student information.
4. An unverified provider cannot display a verification badge.
5. An occupied room cannot be booked.
6. Two simultaneous requests cannot reserve the same final available bed.
7. A payment screenshot cannot confirm a payment.
8. A suspended listing cannot appear as available.
9. An administrator cannot perform actions without permissions.
10. Sensitive actions create audit records.
11. Unauthorised users cannot download private documents.
12. Expired verification cannot appear current.
13. A provider cannot access another organisation's applications.
14. An institution cannot claim an independent listing is institution-approved without authorisation.
15. Financial records cannot be silently altered after reconciliation.

A feature is not complete because its page renders.

It is complete only when its interface, business logic, persistence, validation, permissions and tests work.

---

# PART 25 — DEPLOYMENT AND OPERATIONS

Prepare separate environments:

- Development.
- Testing.
- Staging.
- Production.

Implement:
- Nginx.
- PHP-FPM.
- PostgreSQL.
- Redis.
- Queue workers.
- Scheduler.
- HTTPS.
- Automated backups.
- Logging.
- Monitoring.
- Error tracking.
- Deployment procedures.
- Rollback procedures.

Never commit secrets to version control.

Provide a working environment example without actual credentials.

Document installation and deployment.

---

# PART 26 — DEVELOPMENT ROADMAP

Develop Campus Stay in controlled milestones.

MILESTONE 1 — FOUNDATION
- Repository audit.
- Laravel setup.
- PostgreSQL/PostGIS.
- Authentication.
- Permissions.
- Database architecture.
- Design system.
- Documentation.

MILESTONE 2 — INSTITUTIONAL INFRASTRUCTURE
- Institution directory.
- Campuses.
- Institutional profiles.
- Institutional workspaces.
- Staff management.
- Partnership records.
- Institutional permissions.

MILESTONE 3 — PROPERTY INFRASTRUCTURE
- Providers.
- Organisations.
- Properties.
- Buildings.
- Floors.
- Rooms.
- Beds.
- Inventory.

MILESTONE 4 — MARKETPLACE
- Listings.
- Images.
- Amenities.
- Availability.
- Search.
- Filters.
- Maps.
- Saved properties.

MILESTONE 5 — TRUST
- Provider verification.
- Property verification.
- Document management.
- Fraud reporting.
- Moderation.
- Audit logging.

MILESTONE 6 — STUDENT AND PROVIDER WORKFLOWS
- Enquiries.
- Messaging.
- Applications.
- Application decisions.
- Reservations.
- Notifications.

MILESTONE 7 — INSTITUTIONAL EXPERIENCE
- Institutional dashboards.
- Official accommodation.
- Provider reporting.
- Accommodation analytics.
- Announcements.

MILESTONE 8 — ADMINISTRATION
- Complete administrative dashboard.
- User management.
- Verification management.
- Listing moderation.
- Support.
- Disputes.
- Reports.

MILESTONE 9 — COMMERCIAL AND MANAGEMENT EXPANSION
- Residence management.
- Tenancy.
- Agreements.
- Financial records.
- Subscriptions.
- Payment integrations.

MILESTONE 10 — PRODUCTION AND PILOT
- Security testing.
- Performance testing.
- User acceptance testing.
- Provider onboarding.
- Institutional pilot.
- Production deployment.
- Monitoring.

Each milestone must have explicit acceptance criteria.

Do not begin the next milestone until the current milestone's critical requirements are implemented and tested.

---

# PART 27 — DEVELOPMENT WORKFLOW

Before modifying anything:

1. Inspect the repository.
2. Identify the existing development environment.
3. Identify installed dependencies.
4. Inspect existing code.
5. Identify existing tests.
6. Review existing documentation.
7. Identify current database configuration.
8. Determine whether existing work must be preserved.

Do not overwrite functioning code without justification.

Before implementation:

1. Produce the proposed architecture.
2. Produce a database entity relationship diagram.
3. Define module boundaries.
4. Define the repository structure.
5. Identify dependencies.
6. Define development milestones.
7. Establish acceptance criteria.

Then implement incrementally.

For each feature:

1. Explain its purpose.
2. Identify dependencies.
3. Design its database requirements.
4. Implement backend functionality.
5. Implement frontend functionality.
6. Implement validation.
7. Implement authorisation.
8. Add automated tests.
9. Run tests.
10. Resolve failures.
11. Review security.
12. Update documentation.

Do not generate the entire application in one enormous coding operation.

Do not use placeholder buttons or fake data to represent completed functionality.

Use seed data only for explicitly identified development and testing environments.

Do not silently change previously established architectural decisions.

Maintain a project progress document and update it after every milestone.

---

# PART 28 — REQUIRED PROJECT DOCUMENTATION

Maintain the following documents in the repository:

docs/
- PRODUCT_REQUIREMENTS.md
- SYSTEM_ARCHITECTURE.md
- DATABASE_DESIGN.md
- API_SPECIFICATION.md
- SECURITY_MODEL.md
- PERMISSIONS_MATRIX.md
- INSTITUTIONAL_WORKFLOWS.md
- MARKETPLACE_WORKFLOWS.md
- BOOKING_WORKFLOWS.md
- DEPLOYMENT_GUIDE.md
- TESTING_STRATEGY.md
- DEVELOPMENT_ROADMAP.md
- DECISION_LOG.md
- PROJECT_STATUS.md

Create an architecture decision record for important architectural choices.

Maintain a clear record of:
- Completed features.
- Incomplete features.
- Known defects.
- Technical debt.
- Pending decisions.
- Test results.
- Current milestone.

---

# PART 29 — DEFINITION OF DONE

A feature is complete only when:

- Its interface is implemented.
- Its backend is implemented.
- Its database integration works.
- Its validation works.
- Its permissions work.
- Its error handling works.
- Its edge cases are covered.
- Its tests pass.
- Its documentation is updated.

The platform must support the complete intended user workflows.

A beautiful frontend with disconnected backend functionality is not an acceptable result.

A backend full of endpoints with an unusable frontend is not an acceptable result.

The product must work as an integrated system.

---

# PART 30 — FINAL DEVELOPMENT INSTRUCTION

Think and work as the technical architect of a commercial student-accommodation technology company.

Prioritise:

1. Correct architecture.
2. Data integrity.
3. Security.
4. Trust.
5. Usability.
6. Maintainability.
7. Performance.
8. Scalability.
9. Commercial practicality.

Identify missing requirements.

Challenge weak assumptions.

Avoid unnecessary complexity.

Do not overengineer the initial release.

Do not compromise foundational architecture to save a few development hours.

Do not claim features are complete without evidence.

The final product must be capable of operating as a Zimbabwean student-accommodation platform, supporting independent providers, institutional partnerships, students and residence operators.

## YOUR FIRST TASK

Do not immediately start generating application code.

Begin by:

1. Auditing the existing repository and development environment.
2. Producing a detailed system architecture.
3. Producing a complete database entity relationship diagram.
4. Producing the proposed Laravel project/module structure.
5. Producing the institutional, student and provider permission matrix.
6. Producing the initial user journeys.
7. Producing the milestone-based implementation plan.
8. Identifying technical risks, dependencies and unresolved decisions.

Present these findings clearly.

Then begin Milestone 1.

Build systematically, test continuously and maintain project documentation throughout development.

Your objective is not to produce the largest amount of code.

Your objective is to build Campus Stay correctly.

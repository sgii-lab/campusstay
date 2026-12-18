# Decision Log

**Status: proposed, awaiting review.** Accepted decisions change only through a new entry.

## Proposed decisions

| # | Decision | Why | Cost or alternative |
|---|---|---|---|
| D1 | Move to Laravel 13 and PHP 8.4 first | Laravel 12 security fixes end 2027-02-24, and PHP 8.2's end 2026-12-31 | Upgrading later, with more code, costs more |
| D2 | Replace MySQL with PostgreSQL and PostGIS | Map search, plus overlap constraints that stop double booking in the database | Any real data must be imported |
| D3 | Filament for platform admin only; move to version 5 | Fast to build for staff. Students, providers and institutions need a tailored mobile interface | Two interface styles to maintain |
| D4 | 12 modules instead of 21 | Search without listings, or payments without tenancies, would be empty shells | A module can be split later |
| D5 | Every provider is an organisation | One ownership rule for one room or 500 beds | Slightly more setup, hidden from the user |
| D6 | Start the API with public reads only | No client needs the rest yet, and each unused endpoint is extra attack surface | A mobile app would bring the rest forward |
| D7 | Own small roles tables, not a package | Roles must be limited to one organisation or institution, which is the core of the security model | We maintain and test it ourselves |
| D8 | Remove the old property, listing, like and request code in slice 1.1 | The site is not live, and the old tables have no rooms, beds, organisations or coordinates. Upgrading code that will be replaced is wasted work | No property pages until Milestone 4; the old code stays in git history |
| D9 | Launch a pilot after Milestone 6 plus essential admin | Real use should shape residence management and billing | Those features arrive after the pilot |
| D10 | Use PostgreSQL and Redis installed on the PC, not containers | PostgreSQL 17 is already running there, and disk space is short | Versions must be kept in step with the server |
| D11 | Host on a GetHost self-managed Cloud VPS, not shared hosting | Full root access allows PostGIS, Redis and queue workers. Its shared plans list cPanel and Memcached but not these | You, or someone you appoint, must maintain the server |
| D12 | One sign-in for everyone; the separate `admin` guard is removed | Admins had to sign in twice. `User::canAccessPanel()` now decides who enters `/admin` | Extra protection for staff comes from MFA in slice 1.2 |
| D13 | Pilot server needs at least 4 GB of memory | PostgreSQL, Redis, PHP, queue workers and malware scanning share one machine | A 1 GB server suits a demonstration only |
| D14 | Admins sign in at `/admin/login` only. Changes D12 | The authenticator code is checked there, so signing in at `/login` would have skipped it | `/login` checks the password, then sends admins to their own page |
| D15 | Emails are stored in lower case, enforced by the database | PostgreSQL treats `Tari@x.com` and `tari@x.com` as different, unlike MySQL | None |
| D16 | Landlords must be 18 or over; students may be younger | A landlord offers contracts. Follows Q6 | Confirm with the lawyer |
| D17 | Deleting an account also deletes its consent records | Nothing else refers to accounts yet | Review the retention period with the lawyer before the pilot |
| D18 | Roles and permissions are defined in code, not in `roles`, `permissions` and `role_permissions` tables. Changes the first database design; D7 otherwise stands | Nobody edits them while the site runs, so a change should be reviewed, tested and recorded like any other code | A new role needs a release. Tables can be added later if admins must define their own roles |
| D19 | Deleting an account also deletes an organisation that has nobody else in it | Otherwise it would be left with no owner | Must be revisited in Milestone 3, when organisations have properties and bookings |
| D20 | Platform staff have no access inside organisations and institutions through their platform role | Keeps each role limited to one place | Admin tools for organisations come with Milestones 2 and 3 |
| D21 | Pages load no JavaScript library. Menus are plain HTML, and a 1 KB script adds the offline message and stops double submissions. Changes the earlier choice of Alpine | Nothing on the pages needs it yet, and phones on slow connections load less. Pages also work without JavaScript | Alpine can return when a page needs it, such as the Milestone 4 filters |
| D22 | Brand colours are the logo's navy and green, where the brief suggested blue or teal accents | The site should match the logo | None |
| D23 | The contact form is replaced by an email address and phone number | It told people their message was sent, then discarded it | A form returns with support tickets, before the pilot |

## Where I recommend departing from the brief

1. **Audit logging moves from Milestone 5 to 1.** Earlier actions would otherwise go unrecorded.
2. **Admin tools ship with each feature, not all in Milestone 8.** Listings cannot launch without moderation.
3. **Tenancy, subscriptions and payment integrations wait until after the pilot.** The brief itself says launch must not depend on payments.
4. **"Occupied" and "Expired" are calculated, not stored.** Stored copies can become wrong.
5. **Legal review and institution talks start now.** They depend on other people and could delay launch more than the code.

## Questions for you

Q1 to Q3 were answered on 2026-12-18. The rest continue on the recommended answer unless you say otherwise.

| # | Question | Recommended | Needed by |
|---|---|---|---|
| Q1 | Is the current site live, or does its database hold real data? | **Answered:** not live, runs on a PC. Slice 1.0 is dropped and no import is planned; the MySQL database stays untouched | Done |
| Q2 | Do you accept PostgreSQL in place of MySQL? | **Answered:** yes | Done |
| Q3 | Where will it be hosted? | **Answered:** localhost for development, possibly GetHost later. See D11. Its VPS page lists Johannesburg and four other locations, so check the choice with the lawyer | Before the pilot |
| Q4 | Which institutions come first, and who supplies campus data? | One or two pilot institutions near you, checked by hand | M2 |
| Q5 | Who will verify providers and moderate listings? | Named people before the pilot | M4, M5 |
| Q6 | Are under-18s allowed? | Allow browsing; require 18 or over to apply until a lawyer advises | M1 registration, M6 |
| Q7 | Do landlords need verification before publishing? | No, but they show as independently listed and every listing is moderated | M4 |
| Q8 | How long does a booking hold last? | 48 hours, configurable | M6 |
| Q9 | Which map tile and SMS suppliers? | Choose on price during M4 and M6 | M4, M6 |
| Q10 | Does the WhatsApp bot stay? | Leave it out until after the pilot | M6 |

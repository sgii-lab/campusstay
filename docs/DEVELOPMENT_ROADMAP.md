# Development Roadmap

**Status: proposed, awaiting review. No application code has been written.**

## How approval works

1. Each milestone is split into slices. I describe a slice and the files it touches.
2. You approve it. Approval covers that slice only.
3. I build it with tests and leave it uncommitted.
4. I show you the diff and test results, then stop.

Installing system software, dropping data, pushing and deploying each need separate approval.

## Order

```mermaid
flowchart LR
    M1[1 Foundation] --> M2[2 Institutions]
    M2 --> M3[3 Properties]
    M3 --> M4[4 Marketplace]
    M4 --> M5[5 Trust]
    M5 --> M6[6 Applications and bookings]
    M6 --> P{{Pilot release}}
    P --> M7[7 Institution experience]
    P --> M8[8 Full administration]
    M7 --> M9[9 Commercial and residence management]
    M8 --> M9
    M9 --> M10[10 Full launch]
```

The pilot release includes the security, backup, monitoring and deployment work from Milestone 10. It is not postponed.

## Milestone 1: Foundation

| Slice | Work | Accept when |
|---|---|---|
| 1.1 Platform | Remove the old property code; Laravel 13, PHP 8.4, Filament 5; PostgreSQL, PostGIS and Redis on the PC; CI, Pint, Larastan; guard against running tests on a real database; admin sign-in and seeded password fixed | The 26 existing tests pass on PostgreSQL in CI; audit findings are cleared or listed |
| 1.2 Identity | Registration with consent, email verification, login, recovery, device sessions, suspension, MFA | Each flow is tested, and suspension ends sessions |
| 1.3 Permissions and audit | Roles, scoped assignments, invitations, audit log | Every cell of the Milestone 1 matrix is tested; the audit log rejects edits |
| 1.4 Design system | Colours, type, forms, tables, navigation, all page states, the four portal layouts | Keyboard and contrast checks pass; works at 360 px wide |
| 1.5 Records | Security model, testing strategy, deployment guide, project status | A new developer can install from the guide alone |

## Later milestones

| Milestone | Delivers | Accept when |
|---|---|---|
| 2 Institutions | Directory, campuses, partnerships, staff, workspace | Staff cannot reach another institution; non-partners are never shown as partners |
| 3 Properties | Organisations, staff, properties to beds, amenities, file uploads and scanning | Cross-organisation access fails; a one-room landlord finishes in one form |
| 4 Marketplace | Listings, charges, photos, moderation queue, search, filters, map, saved listings | Suspended listings vanish from search; itemised costs are correct; exact location never leaks |
| 5 Trust | Both verifications, private documents, reports, investigations | Expired or unverified providers never show a badge; every document view is logged |
| 6 Applications and bookings | Messaging, applications, holds, bookings, notifications | Parallel requests for the last bed give exactly one booking |
| **Pilot** | Hardening, backups, monitoring, support tickets | A restore has been tested; legal review is done; pilot users complete journeys 1 to 3 |
| 7 Institution experience | Dashboards, endorsements, reports, announcements | Institutions see totals only, never identifiable students |
| 8 Full administration | Disputes, analytics, all remaining modules | Every sensitive action is logged and permission-tested |
| 9 Commercial | Tenancies, agreements, payment records, reviews, maintenance, subscriptions | Reconciled records cannot change; screenshots cannot confirm payment |
| 10 Full launch | Load and security testing, onboarding | Agreed targets met on staging |

Basic property endorsements are built in Milestone 3, because listings show those labels from Milestone 4.

## Mandatory test scenarios

| Scenarios from the brief | First tested in |
|---|---|
| 9, 10 (admin permissions, audit records) | 1 |
| 2, 14 (landlord ownership, endorsement claims) | 3 |
| 8 (suspended listings) | 4 |
| 4, 11, 12 (badges, private documents, expiry) | 5 |
| 1, 3, 5, 6, 13 (private records, institution access, occupied rooms, last bed, other organisations) | 6 |
| 7, 15 (payment proof, locked records) | 9 |

Each scenario stays in the suite from then on.

## Risks

| Risk | Effect | Response |
|---|---|---|
| Scope is very large for a first release | Nothing launches | Pilot after Milestone 6 |
| Too few listings at launch | Students leave | Recruit landlords around one campus before opening |
| Identity documents leak | Serious harm and legal exposure | Private storage, scanning, logged access, short retention |
| Data protection duties not met | Launch blocked | Ask a Zimbabwean lawyer now about data protection registration, where data may be hosted, and minors |
| Institutions are slow to sign | The main channel stalls | The product works with no partners |
| No staff to verify and moderate | Trust labels mean little | Name people before Milestone 4 |
| ZiG value changes | Misleading prices | Keep the original currency; never add currencies together |
| Slow or costly mobile data | Pages abandoned | Small pages, compressed images, list view before map |
| Major framework upgrades | Unexpected breakage | Do them first, while there is little code |
| Development disk is 90% full | Builds fail | Containers avoided; free space when possible |
| Self-managed server has no one to maintain it | Outages, missed security updates | Name a maintainer, or price a managed plan, before the pilot |

## Dependencies on you

- Installing PostGIS, Redis and the PHP extensions, which needs your `sudo` password.
- Email sending account before the pilot; SMS and map suppliers later.
- Legal adviser, institution contacts and moderation staff.

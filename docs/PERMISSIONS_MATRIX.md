# Permissions Matrix

**Status: proposed, awaiting review.**

## How access is decided

1. Is the account active, with a verified email where required?
2. Does the user hold a role with the permission, in **this** organisation or institution?
3. Does the policy allow it for this record and its current status?

All three run on the server for every action. Hiding a button is never the control.

## Account categories and roles

| Brief category | How it is represented |
|---|---|
| Student | User with a student profile |
| Individual landlord, property owner | `org_owner` of an individual or business organisation |
| Residence operator | `org_owner` of a business or institution organisation |
| Authorised property representative | `org_manager`, with evidence of authority on file |
| Property management staff | `org_staff` |
| Institution administrator, accommodation officer, moderator | `inst_admin`, `inst_officer`, `inst_moderator` |
| Institutional analyst | `inst_analyst` |
| Platform roles | `super_admin`, `verifier`, `listing_moderator`, `support`, `finance`, `analyst` |

**Key:** F full · E create and edit · V view · – none. Access is always limited to the user's own records, organisation or institution, except in the platform table.

## Students and providers

| Area | Visitor | Student | org_owner | org_manager | org_staff |
|---|---|---|---|---|---|
| Published listings | V | V | V | V | V |
| Student profile | – | F own | – | – | – |
| Saved listings | – | F own | – | – | – |
| Organisation profile | – | – | F | V | V |
| Organisation staff and roles | – | – | F | – | – |
| Properties, rooms, beds | – | – | F | E | V |
| Listings | – | – | F | E, submit | V |
| Prices | – | – | F | E | V |
| Provider verification | – | – | F | V | – |
| Applications | – | F own | F | Decide | V |
| Application documents | – | F own | V | V | – |
| Bookings | – | Request, cancel own | F | Confirm, cancel | V |
| Messages | – | Own conversations | Organisation's | Organisation's | Organisation's |
| Tenancies | – | V own | F | E | V |
| Payment records | – | V own | Record, reconcile | Record | – |
| Maintenance | – | Create own | F | F | E |
| Reviews | V | Create after stay | Respond | Respond | V |
| Subscription | – | – | F | V | – |

Providers see a student's details only through an application, booking or conversation with them.

## Institutions

| Area | inst_admin | inst_officer | inst_moderator | inst_analyst |
|---|---|---|---|---|
| Institution profile | E | V | V | V |
| Campuses | E | E | V | V |
| Staff and invitations | F | – | – | – |
| Announcements | F | E | Hide | V |
| Institution-operated residences | F | E | V | V |
| Endorse a property | Grant, revoke | Grant, revoke | – | – |
| Report a provider | Create | Create | Create | – |
| Partnership settings | V, request change | V | – | – |
| Analytics (totals only) | V | V | V | V |
| Student names, applications, messages, payments | – | – | – | – |

- Partnership level and status are changed by Campus Stay only.
- Totals covering fewer than 10 students are hidden, so individuals cannot be identified.
- Staff who run an institution's own residence also need an `org_*` role there. That is the only way they can see applicants.

## Platform

| Area | super_admin | verifier | listing_moderator | support | finance | analyst |
|---|---|---|---|---|---|---|
| Users | F | V | V | V, suspend | V | – |
| Platform roles | F | – | – | – | – | – |
| Institutions, campuses, partnerships | F | V | V | V | V | V |
| Organisations | F | V | V, suspend | V | V | V |
| Listing moderation | F | V | Approve, reject, suspend | V | – | V |
| Verification decisions | F | Decide | – | V status | – | – |
| Identity documents | V, logged | V, logged | – | – | – | – |
| Applications and bookings | V | – | V | V | V | Totals |
| Private messages | Reported only, logged | – | Reported only, logged | Reported only, logged | – | – |
| Reports and investigations | F | E | F | Create | – | Totals |
| Financial records | V | – | – | V | F, no edits after reconciling | Totals |
| Plans and subscriptions | F | – | – | V | F | Totals |
| Support tickets | F | Assigned | Assigned | F | Assigned | – |
| System settings | F | – | – | – | – | – |
| Audit log | V | – | – | – | – | – |
| Data export | F, logged | – | – | – | Finance only, logged | Totals only |

## Standing rules

- No one can verify, approve or endorse something they own or submitted.
- Nobody can edit or delete the audit log, including `super_admin`.
- Platform staff must use MFA. Managing staff and changing platform roles ask for the password again.
- An organisation or institution must always keep at least one owner or administrator.
- Suspending an account ends its sessions immediately.

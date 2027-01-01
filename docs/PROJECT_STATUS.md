# Project Status

**Updated:** 2027-01-02
**Current milestone:** 1, Foundation. Slice 1.2 is complete on the branch `slice-1.2-identity`. Slice 1.3 is complete on the branch `slice-1.3-permissions`. Slice 1.4 is complete on the branch `slice-1.4-design-system`. Slice 1.5 is complete on the branch `slice-1.5-records`, which completes milestone 1. Milestone 2, Institutions, is next.

| Slice | State |
|---|---|
| 1.1 Platform | Complete |
| 1.2 Identity | Complete |
| 1.3 Permissions and audit | Complete |
| 1.4 Design system | Complete |
| 1.5 Records | Complete |

## Last checks

Run on 2027-01-02 on the PC's own PostgreSQL 17 databases, after updating the Composer packages to fix 14 advisories published since slice 1.4.

| Check | Result |
|---|---|
| Tests | 139 passed |
| Pages in a browser (`npm run check:pages`): accessibility, keyboard, 360 px width | 90 checks, no problems |
| Code style and static analysis (level 6) | Clean |
| Composer and npm advisories | None |
| GitHub Actions | Updated, not run yet |

## Known defects

| Defect | Planned for |
|---|---|
| The privacy policy and terms match what the site does, but no lawyer has reviewed them | Before the pilot |
| The deployment guide was checked on a development PC only, not yet followed on a real server | Before the pilot |
| People are not asked to accept again when the terms or privacy version changes | Before the pilot |
| Phone numbers are not verified | When an SMS supplier is chosen (Q9) |
| Institutions cannot be created yet, so institution roles are tested but have no real use | 2 |
| Database administrators can still bypass the audit log's protection, because the app's database user owns the table | Before the pilot, with a restricted database user |
| The under-18 rule on applying has no effect yet, because applications do not exist | 6 |

## Pending decisions

Q4 to Q10 in [DECISION_LOG.md](DECISION_LOG.md).

## Documents still to write

| Document | Written in |
|---|---|
| INSTITUTIONAL_WORKFLOWS | Milestone 2 |
| MARKETPLACE_WORKFLOWS, API_SPECIFICATION | Milestone 4 |
| BOOKING_WORKFLOWS | Milestone 6 |

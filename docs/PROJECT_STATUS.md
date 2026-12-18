# Project Status

**Updated:** 2026-12-18
**Current milestone:** 1, Foundation. Slice 1.1 is complete on the branch `slice-1.1-platform`; slice 1.2 is waiting for authorisation.

| Slice | State |
|---|---|
| 1.1 Platform | Complete |
| 1.2 Identity | Not started, needs authorisation |
| 1.3 Permissions and audit | Not started |
| 1.4 Design system | Not started |
| 1.5 Records | Not started |

## Last checks

Run on the PC's own PostgreSQL 17 databases.

| Check | Result |
|---|---|
| Tests | 51 passed |
| Code style and static analysis (level 6) | Clean |
| Composer and npm advisories | None |
| GitHub Actions | Updated, not run yet |

## Known defects

| Defect | Planned for |
|---|---|
| The contact form says the message was sent, but discards it | Before the pilot, with support tickets |
| About, privacy and terms pages describe features that do not exist yet | 1.4, then legal review |
| Landlords have no change-password link; password changes return to the student dashboard | 1.2 |
| `npm run dev` passes `--host`, which opens the dev server to the network despite `vite.config.js` | Awaiting a decision |

## Pending decisions

Q4 to Q10 in [DECISION_LOG.md](DECISION_LOG.md).

## Documents still to write

| Document | Written in |
|---|---|
| SECURITY_MODEL, TESTING_STRATEGY, DEPLOYMENT_GUIDE | Milestone 1 |
| INSTITUTIONAL_WORKFLOWS | Milestone 2 |
| MARKETPLACE_WORKFLOWS, API_SPECIFICATION | Milestone 4 |
| BOOKING_WORKFLOWS | Milestone 6 |

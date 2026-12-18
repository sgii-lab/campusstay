# Project Status

**Updated:** 2026-12-18
**Current milestone:** 1, Foundation. Slice 1.2 is complete on the branch `slice-1.2-identity`; slice 1.3 is in progress.

| Slice | State |
|---|---|
| 1.1 Platform | Complete |
| 1.2 Identity | Complete |
| 1.3 Permissions and audit | Not started |
| 1.4 Design system | Not started |
| 1.5 Records | Not started |

## Last checks

Run on the PC's own PostgreSQL 17 databases.

| Check | Result |
|---|---|
| Tests | 81 passed |
| Code style and static analysis (level 6) | Clean |
| Composer and npm advisories | None |
| GitHub Actions | Updated, not run yet |

## Known defects

| Defect | Planned for |
|---|---|
| The contact form says the message was sent, but discards it | Before the pilot, with support tickets |
| About, privacy and terms pages describe features that do not exist yet | 1.4, then legal review |
| People are not asked to accept again when the terms or privacy version changes | Before the pilot |
| Phone numbers are not verified | When an SMS supplier is chosen (Q9) |
| Who suspended an account, and why, is kept only until reinstatement | 1.3, with the audit log |
| The under-18 rule on applying has no effect yet, because applications do not exist | 6 |

## Pending decisions

Q4 to Q10 in [DECISION_LOG.md](DECISION_LOG.md).

## Documents still to write

| Document | Written in |
|---|---|
| SECURITY_MODEL, TESTING_STRATEGY, DEPLOYMENT_GUIDE | Milestone 1 |
| INSTITUTIONAL_WORKFLOWS | Milestone 2 |
| MARKETPLACE_WORKFLOWS, API_SPECIFICATION | Milestone 4 |
| BOOKING_WORKFLOWS | Milestone 6 |

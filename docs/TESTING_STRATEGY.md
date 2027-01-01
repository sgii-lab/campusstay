# Testing Strategy

A feature is finished when its rules are tested, not when it looks right.

## The checks

| Check | Command | What it finds |
|---|---|---|
| Automated tests | `php artisan test` | Broken rules and flows |
| Code style | `composer lint` (`vendor/bin/pint` fixes it) | Inconsistent formatting |
| Static analysis | `composer analyse` | Wrong types and impossible calls. No exceptions list: fix the code |
| Pages in a browser | `npm run check:pages` | Poor contrast, missing labels, sideways scrolling, controls the keyboard cannot reach |
| Known vulnerabilities | `composer audit`, `npm audit` | Unsafe packages |

GitHub Actions is set up to run all of them except `npm audit` for `main` and for pull requests to it. **It has not run yet.**

## Where tests go

| Folder | For |
|---|---|
| `tests/Feature/<Module>` | Most tests: a request or action, with the real database |
| `tests/Unit/<Module>` | Pure rules with no database, such as the permissions matrix |
| `tests/Architecture` | Which module may use which. Add each new module there |
| `tests/Browser` | The page check. Add every new page to the list in `check.mjs` |
| `tests/Concurrency` | Two people acting at the same moment. Starts with bookings in Milestone 6 |

## What every feature must test

1. The normal path works.
2. A person **without** the permission is refused: a visitor, a member with a lesser role, and the owner of **another** organisation.
3. Wrong and missing input is refused with a clear message.
4. The limits hold: the last one, the day before and after a date, used twice.
5. Sensitive actions leave an audit entry.

Add the feature's row to `RolePermissionsTest` by hand from the matrix. Copying it from the code would prove nothing.

## Make sure a test can fail

Break the protection on purpose and run its test. If it still passes, the test is wrong. This has already caught one: a test for a stolen invitation link passed only because the thief was under 18.

For a bug, write the failing test first, then fix it.

## The test database

Tests use PostgreSQL, as in production, because SQLite would accept things PostgreSQL refuses. They run in `campusstay_test` and stop if given any other database. `check:pages` empties that database, so do not run it at the same time as the tests.

## What these checks cannot tell you

- Whether the page is clear and pleasant. Look at it, on a phone too.
- How it behaves in Safari, Firefox or on old phones. Try these by hand before the pilot.
- Whether email arrives. Check on the server, as in the [deployment guide](DEPLOYMENT_GUIDE.md).
- How it copes with many visitors. Load testing comes before the pilot.

## Before a milestone is accepted

- All checks pass on a clean copy.
- The milestone's "Accept when" line in [DEVELOPMENT_ROADMAP.md](DEVELOPMENT_ROADMAP.md) is shown to be true.
- Someone has walked through the main journeys in [USER_JOURNEYS.md](USER_JOURNEYS.md) in a browser.
- [SECURITY_MODEL.md](SECURITY_MODEL.md) covers what is new, and [PROJECT_STATUS.md](PROJECT_STATUS.md) lists what is still wrong.

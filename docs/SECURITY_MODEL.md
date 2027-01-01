# Security Model

What we protect, from whom, and how. It covers what exists today. Each milestone adds its own rows before it is accepted. Who may do what is in [PERMISSIONS_MATRIX.md](PERMISSIONS_MATRIX.md).

## What we protect

| Information | Why it matters |
|---|---|
| Accounts and passwords | Give access to everything else |
| Names, contact details, dates of birth | Personal information, some of it about people under 18 |
| Roles in organisations and institutions | Decide who can see and change other people's records |
| Audit log | Evidence when something goes wrong |
| `APP_KEY`, the `.env` file and backups | Anyone holding them can read or forge the rest |

Later milestones add identity documents, exact addresses, messages and payment records.

## Who we defend against

- Strangers guessing passwords or trying addresses.
- Signed-in users reaching for records that are not theirs.
- Former staff, and staff doing more than their job allows.
- Someone using a lost phone or a shared computer.
- A mistake in our own code.

## Rules for all code

1. The server checks permission for every action. Hiding a button is never the control.
2. Permission questions go through `User::hasPermission()` with the workspace named. Do not compare role names elsewhere.
3. Start queries from the user's own workspace. Outsiders get a 404, members without permission a 403.
4. Changes to roles, accounts and money happen in an action class, in one transaction with their audit entry.
5. Never put passwords, tokens or contact details in the audit log or in error messages.
6. Show text with `{{ }}`. Never use `{!! !!}` with anything a person typed.
7. Store secrets only in `.env`, and links' secret codes only as hashes.

## Threats and protections

| Threat | Protection | Checked by |
|---|---|---|
| Password guessing | 5 failed sign-ins per email and address, then a wait. Limits on every other form that checks your password or sends an email | `AuthenticationTest`, `SessionsTest` |
| Stolen administrator password | An authenticator code is required for all platform staff, who cannot sign in anywhere else | `AdminAccessTest` |
| Stolen or forgotten session | People see their devices and can sign out the others. Changing the password signs them out too | `SessionsTest` |
| Unattended computer | Managing staff and changing platform roles ask for the password again | `StaffTest`, `RolesTest` |
| Finding out who has an account | Sign-in errors do not say whether the email exists. **Registration and password reset still do** | Not covered |
| Reaching another organisation's records | Roles count only in their own workspace; unguessable addresses; 404 for outsiders | `RolesTest`, `StaffTest`, `InterfaceTest` |
| Giving yourself more power | Only owners, administrators and super admins change roles; the database refuses a role in the wrong place | `RolesTest` |
| Forwarded or old invitation | Works once, for the invited and verified address, for 7 days, while the sender still has the right to invite | `StaffTest` |
| Nobody left in charge | The last owner, administrator or super admin cannot leave, even if two leave at once | `RolesTest` (not the simultaneous case) |
| Hiding what was done | The database refuses to change audit entries. In production the website's database user also lacks the right to | `AuditLogTest`, [deploy/database.sh](../deploy/database.sh) |
| Forged requests and injected code or queries | Laravel's form tokens, escaped output and bound query values | Framework |
| Forged links in emails | The site answers only to the address in `APP_URL`, and the web server refuses other names over HTTP and HTTPS | `TrustedHostsTest`, [deploy/nginx.conf](../deploy/nginx.conf) |
| Pages framed by another site | `X-Frame-Options` from the web server | [deploy/nginx.conf](../deploy/nginx.conf) |
| Known holes in packages | `composer audit` on every push; Debian security updates | GitHub Actions |
| Development tools left on | `/dev/mail` and `/design-system` do not exist in production | `DevMailboxTest` |

## Known gaps

| Gap | Risk | Plan |
|---|---|---|
| Registration and password reset reveal whether an email is registered | Someone can check if a person uses the site | Decide before the pilot |
| Passwords need only 8 characters, and leaked ones are accepted | Accounts reused from other sites can be broken into | Before the pilot |
| Owners and institution administrators cannot use an authenticator app | Their password alone opens student applications later | Milestone 6, before applications open |
| No Content Security Policy | One less barrier if injected code gets through | Before the pilot |
| The server's administrator can still alter the audit log | Needs trust in that person | Off-site backups limit it |
| No independent security test | We may have missed something | Before the pilot |

## If something goes wrong

1. **Contain it.** Suspend the account in `/admin/users`, which ends its sessions. If the whole site is affected, run `php artisan down`.
2. **Keep the evidence.** Run `deploy/backup.sh`, then copy that file and `storage/logs` off the server before changing anything.
3. **Find out what happened** in **Audit log** and in the web server's log.
4. **Close the way in.** Change any exposed secret. Emptying the `sessions` table signs everyone out. Changing `APP_KEY` does too, but also disables every authenticator app, so use it only if the key itself leaked.
5. **Tell people.** Ask the lawyer at once which authority and users must be told, and how soon.
6. **Write down** what happened and add a test that would have caught it.

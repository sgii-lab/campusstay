# CampusStay ZW 🏠

CampusStay ZW is a web platform designed to help students in Zimbabwe find affordable accommodation near their campuses. It connects landlords directly with students, offering a transparent, user‑friendly experience for listing, browsing, and securing rooms.

---

The platform is being rebuilt. Accounts, the information pages and admin sign-in work today. Property search, bookings and institution workspaces are planned: see [docs/DEVELOPMENT_ROADMAP.md](docs/DEVELOPMENT_ROADMAP.md) and [docs/PROJECT_STATUS.md](docs/PROJECT_STATUS.md).

## Requirements

- PHP 8.4 with `pdo_pgsql`, `redis`, `bcmath`, `intl`, `gd` and `zip`
- PostgreSQL 17 with PostGIS 3
- Redis
- Composer, and Node.js 22 (or 20.19 and later)

## Install

```bash
git clone git@github.com:sgii-lab/campusstay.git
cd campusstay
composer install
npm ci && npm run build
cp .env.example .env
php artisan key:generate
```

In `.env`, set `DB_PASSWORD`, `ADMIN_EMAIL` and an `ADMIN_PASSWORD` of at least 12 characters. Then:

```bash
bash database/setup.sh      # creates the databases; asks for your sudo password
php artisan migrate --seed  # creates the tables and the first admin
php artisan serve
```

The admin panel is at `/admin`. On first sign-in you link an authenticator app, such as Google Authenticator, and receive recovery codes. Keep those codes somewhere safe.

## Emails while developing

No email is really sent. With `APP_ENV=local` in `.env`, open `/dev/mail` to read them and follow their links. The page does not exist in production, and only answers a browser on the same computer.

## Checks

```bash
php artisan test    # uses the campusstay_test database only
composer lint       # code style
composer analyse    # static analysis
npm run check:pages # every page in a real browser; needs Chromium or Chrome
```

If the app still refers to deleted code after an update, run `php artisan optimize:clear`.

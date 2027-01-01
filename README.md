# CampusStay ZW

CampusStay ZW is a student accommodation platform for Zimbabwe. It is being rebuilt. Accounts, staff invitations, the information pages and the admin panel work today. Property search and bookings are planned.

## Install on your computer

These steps are for Debian 13 or a system based on it. Elsewhere, install the same versions another way: PHP 8.4, PostgreSQL 17 with PostGIS 3, Redis, Composer, and Node.js 22 (or 20.19 and later).

1. Install what it needs:

   ```bash
   sudo apt install --no-install-recommends git unzip composer nodejs npm redis-server postgresql-17 postgresql-17-postgis-3 \
       php8.4-cli php8.4-pgsql php8.4-redis php8.4-bcmath php8.4-intl php8.4-gd \
       php8.4-zip php8.4-mbstring php8.4-xml php8.4-curl
   ```

2. Get the code. This needs access to the repository and an [SSH key on GitHub](https://docs.github.com/en/authentication/connecting-to-github-with-ssh):

   ```bash
   git clone git@github.com:sgii-lab/campusstay.git
   cd campusstay
   composer install
   npm ci && npm run build
   cp .env.example .env
   php artisan key:generate
   ```

3. Open `.env` and set `DB_PASSWORD` (choose one), `ADMIN_EMAIL`, and an `ADMIN_PASSWORD` of at least 12 characters.

4. Create the databases and start the site:

   ```bash
   bash database/setup.sh      # asks for your sudo password
   php artisan migrate --seed  # creates the tables and the first administrator
   php artisan serve
   ```

Open <http://127.0.0.1:8000>. The admin panel is at `/admin`. On first sign-in you link an authenticator app, such as Google Authenticator, and receive recovery codes. Keep those codes somewhere safe.

While changing pages, also run `npm run dev` in a second terminal, so changes show at once.

To put the site on a server, follow the [deployment guide](docs/DEPLOYMENT_GUIDE.md) instead.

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

## Documents

| Document | Answers |
|---|---|
| [PROJECT_STATUS](docs/PROJECT_STATUS.md) | What is done, and what is known to be wrong? |
| [DEVELOPMENT_ROADMAP](docs/DEVELOPMENT_ROADMAP.md) | What comes next? |
| [SYSTEM_ARCHITECTURE](docs/SYSTEM_ARCHITECTURE.md), [DATABASE_DESIGN](docs/DATABASE_DESIGN.md) | How is it built? |
| [DECISION_LOG](docs/DECISION_LOG.md) | Why was it built this way? |
| [PERMISSIONS_MATRIX](docs/PERMISSIONS_MATRIX.md), [SECURITY_MODEL](docs/SECURITY_MODEL.md) | Who may do what, and how is it protected? |
| [USER_JOURNEYS](docs/USER_JOURNEYS.md), [PRODUCT_REQUIREMENTS](docs/PRODUCT_REQUIREMENTS.md) | What should it do for people? |
| [TESTING_STRATEGY](docs/TESTING_STRATEGY.md) | How do we know it works? |
| [DEPLOYMENT_GUIDE](docs/DEPLOYMENT_GUIDE.md) | How does it run on a server? |

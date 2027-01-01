# Deployment Guide

How to put CampusStay on one server, update it, back it up and recover it. To install it on your own computer instead, follow the [README](../README.md).

**Do not open the site to the public yet.** The [checklist](#before-real-people-use-it) at the end lists what is missing.

## What you need

| Item | Why |
|---|---|
| A VPS with **Debian 13** and at least **4 GB** of memory | Debian 13 supplies every version we need: PHP 8.4, PostgreSQL 17, PostGIS 3, Redis and Node.js 20. See D11 and D13 |
| A domain name pointing to the server | Needed for HTTPS |
| An account with an email service | The site cannot verify accounts without one |
| Somewhere outside the server for backups | A backup on the same server is lost with it |

Replace `campusstay.example` with your domain everywhere below.

## 1. Prepare the server

Sign in as a user who can use `sudo`. Use an SSH key, and turn off password sign-in for SSH once the key works.

```bash
sudo apt update && sudo apt upgrade
sudo apt install --no-install-recommends git unzip acl ufw unattended-upgrades nginx certbot python3-certbot-nginx \
    php8.4-fpm php8.4-cli php8.4-pgsql php8.4-redis php8.4-bcmath php8.4-intl php8.4-gd \
    php8.4-zip php8.4-mbstring php8.4-xml php8.4-curl composer \
    postgresql-17 postgresql-17-postgis-3 redis-server nodejs npm

sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
```

PostgreSQL and Redis accept connections from this server only. Keep it that way.

Create the `deploy` user, who owns the code. The website itself runs as `www-data` and cannot change the code.

```bash
sudo adduser deploy
sudo usermod -aG sudo deploy
sudo install -d -o deploy -g www-data -m 750 /var/www/campusstay
sudo install -d -o deploy -g deploy -m 700 /var/backups/campusstay
```

**Do everything from here on as `deploy`.** Sign in as that user, or run `sudo -iu deploy`.

## 2. Get the code

The server needs its own read-only key. Create one, then add the printed line on GitHub under the repository's **Settings → Deploy keys**.

```bash
ssh-keygen -t ed25519 -f ~/.ssh/id_ed25519 -N ''
cat ~/.ssh/id_ed25519.pub
```

```bash
git clone git@github.com:sgii-lab/campusstay.git /var/www/campusstay
cd /var/www/campusstay
setfacl -R -m u:www-data:rwX,u:deploy:rwX,d:u:www-data:rwX,d:u:deploy:rwX storage bootstrap/cache
```

## 3. Create the database

```bash
deploy/database.sh
```

## 4. Write the settings

```bash
cp deploy/env.production.example .env
sudo chown deploy:www-data .env
chmod 640 .env
sed -i "s|^APP_KEY=.*|APP_KEY=base64:$(openssl rand -base64 32)|" .env
nano .env
```

Fill in `APP_URL`, the `MAIL_` lines, `ADMIN_EMAIL` and an `ADMIN_PASSWORD` of at least 12 characters. `APP_URL` must be the exact address people use, such as `https://campusstay.example`: the site answers **Bad request** to any other name, including `www.`.

**Save a copy of `APP_KEY` in a password manager.** Authenticator app secrets are encrypted with it. Without it, a restored backup locks every platform administrator out.

## 5. Install

Name the version to install: a tag such as `v1.0.0`, or a branch such as `main`.

```bash
deploy/update.sh main
sudo -u www-data php artisan db:seed --force
sed -i 's/^ADMIN_PASSWORD=.*/ADMIN_PASSWORD=/' .env
php artisan optimize
```

The second command creates the first administrator. The last two remove that password from the server's settings.

## 6. Turn on the website

```bash
sudo cp deploy/nginx.conf /etc/nginx/sites-available/campusstay
sudo sed -i 's/campusstay\.example/YOUR-DOMAIN/' /etc/nginx/sites-available/campusstay
sudo ln -s /etc/nginx/sites-available/campusstay /etc/nginx/sites-enabled/campusstay
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
sudo certbot --nginx --redirect -d YOUR-DOMAIN
```

Certbot renews the certificate by itself. You can only sign in over HTTPS, because the sign-in cookie is never sent without it.

## 7. Check it

- [ ] `https://YOUR-DOMAIN/up` opens, and `http://` redirects to `https://`.
- [ ] `/design-system` and `/dev/mail` show **Page not found**.
- [ ] Register a test account. The email arrives, not in spam, and its link works.
- [ ] Sign in at `/admin/login`, link an authenticator app and store the recovery codes safely.
- [ ] Delete the test account from its profile page.

If emails go to spam, add the SPF, DKIM and DMARC records your email service gives you.

## Updating

Read the release's notes, then:

```bash
cd /var/www/campusstay
deploy/update.sh v1.1.0
```

This backs up the database, shows a maintenance page, installs the version, updates the database and reopens the site. If a step fails, the site stays on the maintenance page. Fix the cause and run the command again, or go back.

**Going back:** run `deploy/update.sh` with the previous version. That does not undo database changes. If the old version cannot work with the new tables, restore the backup made at the start of the update. Anything saved since then is lost.

## Running commands

Run anything that uses the database as the website's user, or PostgreSQL refuses it:

```bash
sudo -u www-data php artisan about
```

After changing `.env`, run `php artisan optimize` as `deploy`, then `sudo systemctl reload php8.4-fpm`.

## Backups

Run `crontab -e` as `deploy` and add a nightly backup:

```
15 2 * * * /var/www/campusstay/deploy/backup.sh >/dev/null
```

Then, every day, copy `/var/backups/campusstay` to another place. The safest way is for the other machine to fetch the files, so that someone who breaks into the server cannot delete the copies. Backups contain personal information: keep them encrypted and private.

### Practise restoring

Do this before launch and every three months. It uses a separate database and leaves the live one alone.

```bash
backup=$(ls -t /var/backups/campusstay/*.dump | head -1)
sudo -u postgres createdb campusstay_restore
sudo -u postgres pg_restore --exit-on-error -d campusstay_restore < "$backup"
sudo -u postgres psql campusstay_restore -c 'SELECT count(*) FROM users'
sudo -u postgres dropdb campusstay_restore
```

### Restore for real

This **replaces the live data**. It keeps the damaged database under another name until you delete it.

```bash
cd /var/www/campusstay
backup=/var/backups/campusstay/CHOOSE-A-FILE.dump
php artisan down
sudo systemctl stop php8.4-fpm
sudo -u postgres psql -c 'ALTER DATABASE campusstay RENAME TO campusstay_damaged'
deploy/database.sh
sudo -u postgres pg_restore --exit-on-error --clean --if-exists -d campusstay < "$backup"
sudo systemctl start php8.4-fpm
php artisan up
```

On a new server, follow steps 1 to 6 first with the saved `APP_KEY`.

## Watching the site

- Point a free uptime service at `https://YOUR-DOMAIN/up`.
- Errors are in `storage/logs`, one file a day for 14 days.
- Check free disk space with `df -h`. A full disk stops PostgreSQL.
- Debian installs security updates by itself. Restart the server when `/var/run/reboot-required` exists.

No queue worker or scheduled job is needed yet. This guide gains a section when the first feature uses one.

## Before real people use it

- [ ] A lawyer has reviewed the terms and the privacy policy, including where the server is (Q3).
- [ ] The known defects marked "Before the pilot" in [PROJECT_STATUS.md](PROJECT_STATUS.md) are closed.
- [ ] Someone is named to apply updates and answer alerts (D11).
- [ ] Backups leave the server every day, and a restore has been practised.
- [ ] An independent person has tested the site's security.

#!/usr/bin/env bash
# Creates the local PostgreSQL databases. Safe to run again: it never drops anything.
# Run from the project folder:  bash database/setup.sh
set -euo pipefail
cd "$(dirname "$0")/.."

read_env() { grep -E "^$1=" .env | tail -1 | cut -d= -f2- | sed -E "s/^[\"'](.*)[\"']$/\1/"; }

[ "$(read_env DB_CONNECTION)" = "pgsql" ] || { echo "Set DB_CONNECTION=pgsql in .env first."; exit 1; }
db=$(read_env DB_DATABASE); user=$(read_env DB_USERNAME); pass=$(read_env DB_PASSWORD)
[ -n "$db" ] && [ -n "$user" ] && [ -n "$pass" ] || { echo "Set DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env first."; exit 1; }

# The password travels over stdin, so it never appears in the process list.
create() {
    { printf "\\\\set db '%s'\n\\\\set usr '%s'\n\\\\set pass '%s'\n" "$1" "$2" "${3//\'/\'\'}"; cat <<'SQL'
SELECT format('CREATE ROLE %I LOGIN', :'usr') WHERE NOT EXISTS (SELECT FROM pg_roles WHERE rolname = :'usr') \gexec
SELECT format('ALTER ROLE %I PASSWORD %L', :'usr', :'pass') \gexec
SELECT format('CREATE DATABASE %I OWNER %I', :'db', :'usr') WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = :'db') \gexec
SELECT format('REVOKE CONNECT ON DATABASE %I FROM PUBLIC', :'db') \gexec
\connect :db
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS btree_gist;
SQL
    } | (cd / && ${PSQL:-sudo -u postgres psql} -v ON_ERROR_STOP=1 -q)
    echo "Ready: $1"
}

create "$db" "$user" "$pass"
# The test account is public knowledge, so it can only open the test database.
create campusstay_test campusstay_test campusstay_test

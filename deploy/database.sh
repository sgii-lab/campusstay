#!/usr/bin/env bash
# Creates the production database. Run once, as a user who can use sudo.
#
# Nobody needs a database password: PostgreSQL recognises the Linux user.
#   deploy    owns the tables and runs migrations
#   www-data  is the website. It reads and writes rows, but cannot change tables
#             or touch existing audit log entries (see update.sh)
set -euo pipefail

cd /
sudo -u postgres psql -v ON_ERROR_STOP=1 -q <<'SQL'
SELECT 'CREATE ROLE deploy LOGIN' WHERE NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'deploy') \gexec
SELECT 'CREATE ROLE "www-data" LOGIN' WHERE NOT EXISTS (SELECT FROM pg_roles WHERE rolname = 'www-data') \gexec
SELECT 'CREATE DATABASE campusstay OWNER deploy' WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'campusstay') \gexec
REVOKE CONNECT ON DATABASE campusstay FROM PUBLIC;
GRANT CONNECT ON DATABASE campusstay TO "www-data";
\connect campusstay
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS btree_gist;
ALTER DEFAULT PRIVILEGES FOR ROLE deploy IN SCHEMA public GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO "www-data";
ALTER DEFAULT PRIVILEGES FOR ROLE deploy IN SCHEMA public GRANT USAGE, SELECT ON SEQUENCES TO "www-data";
SQL
echo "Ready: campusstay"

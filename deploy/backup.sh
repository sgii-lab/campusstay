#!/usr/bin/env bash
# Saves the database to /var/backups/campusstay and keeps 14 days. Run as deploy.
# These files are on the same server: copy them elsewhere too.
set -euo pipefail
umask 077

folder=/var/backups/campusstay
file="$folder/$(date +%Y-%m-%d-%H%M%S).dump"

pg_dump --format=custom --file="$file.part" campusstay
pg_restore --list "$file.part" >/dev/null # fails if the file is damaged
mv "$file.part" "$file"
find "$folder" -name '*.dump*' -mtime +14 -delete
echo "Saved $file"

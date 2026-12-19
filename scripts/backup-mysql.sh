#!/usr/bin/env bash
set -euo pipefail
umask 077
: "${BACKUP_DIR:?Set private backup directory outside web root}"
: "${MYSQL_CNF:?Set path to private MySQL client option file}"
: "${DB_DATABASE:?Set database name}"
[[ "$DB_DATABASE" =~ ^[a-zA-Z0-9_]+$ ]] || exit 2
[[ -f "$MYSQL_CNF" ]] || exit 2
mkdir -p "$BACKUP_DIR"
stamp=$(date -u +%Y%m%dT%H%M%SZ)
tmp=$(mktemp "$BACKUP_DIR/.db-$stamp-XXXXXX")
trap 'rm -f "$tmp"' EXIT
mysqldump --defaults-extra-file="$MYSQL_CNF" --single-transaction --quick --no-tablespaces "$DB_DATABASE" | gzip -c > "$tmp"
gzip -t "$tmp"
target="$BACKUP_DIR/db-$stamp.sql.gz"
[[ ! -e "$target" ]] || exit 3
mv "$tmp" "$target"
sha256sum "$target" > "$target.sha256"
printf 'Backup created: %s\n' "$target"

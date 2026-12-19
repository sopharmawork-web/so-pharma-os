#!/usr/bin/env bash
set -euo pipefail
umask 077
: "${MYSQL_CNF:?Private MySQL client option file required}"
: "${STAGING_DATABASE:?Dedicated empty staging database required}"
: "${CONFIRM_STAGING_RESTORE:?Set to staging database name}"
[[ "$STAGING_DATABASE" =~ ^[a-zA-Z0-9_]+_restore_test$ ]] || exit 2
[[ "$CONFIRM_STAGING_RESTORE" == "$STAGING_DATABASE" ]] || exit 2
backup=${1:?Backup path required}
[[ -f "$backup" && -f "$backup.sha256" ]] || exit 2
sha256sum -c "$backup.sha256"
gzip -t "$backup"
tables=$(mysql --defaults-extra-file="$MYSQL_CNF" --batch --skip-column-names "$STAGING_DATABASE" -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
[[ "$tables" == 0 ]] || { echo 'Target must be empty' >&2; exit 3; }
gzip -dc "$backup" | mysql --defaults-extra-file="$MYSQL_CNF" "$STAGING_DATABASE"
mysql --defaults-extra-file="$MYSQL_CNF" "$STAGING_DATABASE" -e 'SHOW TABLES'

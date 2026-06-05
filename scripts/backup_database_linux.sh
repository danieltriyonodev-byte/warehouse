#!/usr/bin/env bash
set -euo pipefail
DB_NAME="warehouse"
DB_USER="warehouse_user"
DB_PASS="CHANGE_ME"
BACKUP_DIR="/var/backups/warehouse"
mkdir -p "$BACKUP_DIR"
FILE="$BACKUP_DIR/warehouse_$(date +%Y%m%d_%H%M%S).sql.gz"
mysqldump -u"$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "$FILE"
find "$BACKUP_DIR" -type f -name "warehouse_*.sql.gz" -mtime +14 -delete
echo "Backup selesai: $FILE"

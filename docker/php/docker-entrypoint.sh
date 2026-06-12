#!/usr/bin/env bash
set -e

APP_DIR="/var/www/html/prestashop"

if [ -d "$APP_DIR" ]; then
  chown -R www-data:www-data \
    "$APP_DIR/var" \
    "$APP_DIR/cache" \
    "$APP_DIR/img" \
    "$APP_DIR/modules" \
    "$APP_DIR/themes" \
    "$APP_DIR/translations" \
    "$APP_DIR/upload" \
    "$APP_DIR/download" \
    "$APP_DIR/app/config" 2>/dev/null || true

  find "$APP_DIR/var" "$APP_DIR/cache" -type d -exec chmod 775 {} \; 2>/dev/null || true
  find "$APP_DIR/var" "$APP_DIR/cache" -type f -exec chmod 664 {} \; 2>/dev/null || true
fi

exec "$@"

#!/bin/bash
set -e

# Pastikan folder data dan uploads memiliki hak akses penuh untuk www-data
mkdir -p /var/www/data /var/www/html/uploads
chown -R www-data:www-data /var/www/data /var/www/html/uploads 2>/dev/null || true
chmod -R 777 /var/www/data /var/www/html/uploads 2>/dev/null || true

exec "$@"

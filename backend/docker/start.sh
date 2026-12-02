#!/bin/sh
set -e

# The host chooses the port and passes it in PORT.
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan route:cache
php artisan migrate --force
# Adds the demo data only when the database has no users yet.
php artisan db:seed --force
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground

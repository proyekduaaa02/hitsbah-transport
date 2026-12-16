#!/bin/sh
php artisan storage:link || true
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
exec /usr/bin/supervisord -c /etc/supervisord.conf

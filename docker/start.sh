#!/usr/bin/env bash
set -e

export APACHE_RUN_DIR=${APACHE_RUN_DIR:-/var/run/apache2}
export APACHE_PID_FILE=${APACHE_PID_FILE:-/var/run/apache2/apache2.pid}
export APACHE_RUN_USER=${APACHE_RUN_USER:-www-data}
export APACHE_RUN_GROUP=${APACHE_RUN_GROUP:-www-data}
export APACHE_LOG_DIR=${APACHE_LOG_DIR:-/var/log/apache2}

sed -i "s/Listen 80/Listen ${PORT:-10000}/" /etc/apache2/ports.conf

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

exec apache2 -D FOREGROUND

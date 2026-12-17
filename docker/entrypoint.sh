#!/bin/sh
# Prepara o site antes de o servidor arrancar.
set -e

if [ "$1" = "frankenphp" ]; then
    : "${APP_URL:?Falta no .env. É o endereço do site, por exemplo https://hotelreina.co.mz}"
    : "${APP_KEY:?Falta no .env. Para criar uma: php artisan key:generate --show}"

    touch "$DB_DATABASE"
    php artisan migrate --seed --force
    php artisan optimize
fi

exec "$@"

# PHP e servidor web (Caddy) no mesmo programa: https://frankenphp.dev
FROM dunglas/frankenphp:1.14-php8.4-trixie AS base
WORKDIR /app
RUN install-php-extensions opcache


# Pacotes de PHP, sem os de desenvolvimento.
FROM base AS vendor
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2.11 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
# Primeiro só a lista de pacotes: se ela não mudar, o Docker reaproveita esta parte.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader --no-scripts --no-interaction --prefer-dist
COPY . .
RUN composer dump-autoload --no-dev --optimize --no-interaction


# CSS, JavaScript e fontes compilados.
FROM node:26-trixie-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
RUN npm run build


# Imagem final: só o que o site precisa para funcionar.
FROM base AS production
LABEL app=hotel-reina
ENV APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=sqlite \
    DB_DATABASE=/var/lib/hotel/database.sqlite \
    LOG_CHANNEL=stderr

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php.ini "$PHP_INI_DIR/conf.d/hotel.ini"
COPY docker/Caddyfile /etc/frankenphp/Caddyfile
COPY --chmod=755 docker/entrypoint.sh /usr/local/bin/entrypoint

COPY --from=vendor /app ./
COPY --from=assets /app/public/build ./public/build

# O site corre sem permissões de administrador e só escreve nestas pastas.
RUN setcap -r /usr/local/bin/frankenphp \
    && mkdir -p /var/lib/hotel /data/caddy /config/caddy \
        storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data /var/lib/hotel /data /config storage bootstrap/cache
USER www-data

EXPOSE 80 443 443/udp
# Em produção, o Laravel só responde ao domínio de APP_URL, por isso o teste tem de o indicar.
HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --start-interval=2s \
    CMD curl -fsS -o /dev/null -H "Host: ${APP_URL#*://}" http://127.0.0.1:8080/up
ENTRYPOINT ["entrypoint"]
CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]

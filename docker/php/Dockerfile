# Development image for the Symfony API (and its mail worker).
# The source code is not copied in: compose mounts ./backend, so edits show up at once.
FROM php:8.4-fpm-alpine

# Postgres driver, intl, zip (Composer) and OPcache. Git and unzip are for Composer.
RUN apk add --no-cache git unzip icu-dev libzip-dev postgresql-dev \
    && docker-php-ext-install -j"$(nproc)" intl opcache pdo_pgsql zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY fpm.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint

ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /var/www/app

ENTRYPOINT ["app-entrypoint"]
CMD ["php-fpm"]

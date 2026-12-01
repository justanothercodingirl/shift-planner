#!/bin/sh
# Start-up of the API container. The "php" service sets RUN_SETUP=1 and prepares
# everything; the "worker" service waits until that is done (compose health check)
# and goes straight to its command.
set -e
cd /var/www/app

if [ "$RUN_SETUP" = "1" ]; then
    rm -f /tmp/ready

    # vendor/ lives in a Docker volume, so it is installed here (quick when up to date).
    composer install --no-interaction --prefer-dist

    # The key pair for the JWT login is made once, per volume, and never committed.
    if [ ! -f config/jwt/private.pem ]; then
        php bin/console lexik:jwt:generate-keypair --no-interaction
    fi

    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

    # Setup ran as root; PHP itself runs as www-data and must be able to write its cache.
    mkdir -p var
    chown -R www-data:www-data var config/jwt
    touch /tmp/ready
fi

exec "$@"

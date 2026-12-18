FROM php:8.5.12-fpm-alpine AS tools
RUN apk add --no-cache libpq git unzip \
    && apk add --no-cache --virtual .build-deps postgresql-dev $PHPIZE_DEPS \
    && docker-php-ext-install -j4 pdo_pgsql pcntl \
    && apk del .build-deps
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
ENV COMPOSER_ALLOW_SUPERUSER=1

FROM tools AS runtime
COPY composer.json composer.lock ./
RUN --mount=type=cache,target=/tmp/composer \
    COMPOSER_CACHE_DIR=/tmp/composer composer install --no-dev --no-autoloader --no-scripts --prefer-dist --no-interaction --no-progress
COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && mkdir -p /keys /db-keys \
    && chown -R www-data:www-data /keys /db-keys storage bootstrap/cache \
    && chmod 700 /keys /db-keys \
    && chmod +x docker/entrypoint
USER www-data
ENTRYPOINT ["/app/docker/entrypoint"]
CMD ["php-fpm", "-F"]

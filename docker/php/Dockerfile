FROM php:8.4-fpm-bookworm AS php_base

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libicu-dev libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql intl zip opcache gd bcmath \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
WORKDIR /var/www/html

FROM php_base AS php_dev
ENV APP_ENV=dev
CMD ["php-fpm"]

FROM php_base AS php_prod
ENV APP_ENV=prod APP_DEBUG=0

COPY composer.json composer.lock symfony.lock* ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-autoloader

COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative --no-interaction \
    && mkdir -p var/cache var/log public/uploads \
    && chown -R www-data:www-data var public/uploads

USER www-data
CMD ["php-fpm"]

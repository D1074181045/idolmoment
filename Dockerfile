FROM node:8.17.0 AS frontend-deps

WORKDIR /var/www/html

COPY package.json package-lock.json ./
RUN npm install

COPY artisan webpack.mix.js ./
COPY resources ./resources
COPY public ./public

ARG NPM_BUILD_SCRIPT=prod
ARG MIX_PUSHER_APP_KEY=""
ARG MIX_PUSHER_APP_CLUSTER="mt1"
ENV MIX_PUSHER_APP_KEY="${MIX_PUSHER_APP_KEY}" \
    MIX_PUSHER_APP_CLUSTER="${MIX_PUSHER_APP_CLUSTER}"
RUN set -eu; \
    if [ "${NPM_BUILD_SCRIPT}" = "prod" ]; then \
        npm run prod > /tmp/mix.log 2>&1 || { cat /tmp/mix.log; exit 1; }; \
    else \
        npm run dev > /tmp/mix.log 2>&1 || { cat /tmp/mix.log; exit 1; }; \
    fi; \
    cat /tmp/mix.log; \
    if grep -q "UnhandledPromiseRejectionWarning" /tmp/mix.log; then \
        echo "Laravel Mix failed with an unhandled promise rejection!" >&2; \
        exit 1; \
    fi; \
    grep -q '"/js/vendor.js"' public/mix-manifest.json; \
    grep -q '"/js/sw.js"' public/mix-manifest.json; \
    grep -rq '__REVERB_CONFIG__' public/js/; \
    rm -f /tmp/mix.log

FROM php:8.3-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        libpq-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && pecl install redis-6.3.0 \
    && docker-php-ext-enable redis \
    && a2enmod rewrite \
    && sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
        /etc/apache2/sites-available/*.conf \
        /etc/apache2/apache2.conf \
        /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's!\bListen 80\b!Listen 8080!g' /etc/apache2/ports.conf \
    && sed -ri -e 's!<VirtualHost \*:80>!<VirtualHost *:8080>!g' /etc/apache2/sites-available/*.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-interaction

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

COPY --from=frontend-deps /var/www/html/public /var/www/html/public

RUN chmod +x ./entrypoint.sh

EXPOSE 8080

USER www-data

ENTRYPOINT ["./entrypoint.sh"]
CMD ["apache2-foreground"]
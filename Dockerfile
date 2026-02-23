FROM node:8.17.0 AS frontend-deps

WORKDIR /var/www/html

COPY package.json package-lock.json ./
RUN npm install

FROM php:8.0.12-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    COMPOSER_ALLOW_SUPERUSER=1

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        libonig-dev \
        libxml2-dev \
        libpq-dev \
        libsqlite3-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        xml \
        zip \
    && a2enmod rewrite \
    && sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
        /etc/apache2/sites-available/*.conf \
        /etc/apache2/apache2.conf \
        /etc/apache2/conf-available/*.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.0.9 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install

RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache

COPY --from=frontend-deps /usr/local/bin /usr/local/bin
COPY --from=frontend-deps /usr/local/lib/node_modules /usr/local/lib/node_modules

COPY --from=frontend-deps /var/www/html/node_modules /var/www/html/node_modules

RUN chmod +x ./entrypoint.sh

EXPOSE 80

ENTRYPOINT ["./entrypoint.sh"]
CMD ["apache2-foreground"]

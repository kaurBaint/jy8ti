FROM node:22 AS assets
WORKDIR /app
COPY . .
RUN npm install && npm run build

FROM php:8.4-apache
RUN apt-get update && apt-get install -y libpq-dev libzip-dev libsqlite3-dev unzip \
    && docker-php-ext-install pdo_pgsql pdo_mysql pdo_sqlite zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf
WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --no-dev --optimize-autoloader
RUN mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache \
    && touch database/database.sqlite \
    && chown -R www-data:www-data database storage bootstrap/cache
CMD sh -c "sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf \
    && sed -i \"s/:80>/:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf \
    && php artisan config:cache \
    && php artisan view:cache \
    && (php artisan migrate --force || true) \
    && apache2-foreground"

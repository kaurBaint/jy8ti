FROM node:22 AS assets
WORKDIR /app
COPY . .
RUN npm install && npm run build

FROM php:8.4-apache
RUN apt-get update && apt-get install -y libpq-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql pdo_mysql zip \
    && a2enmod rewrite
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/build ./public/build
RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data storage bootstrap/cache
CMD sh -c "sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf \
    && sed -i \"s/:80>/:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf \
    && echo APP_KEY length: ${#APP_KEY} && php artisan config:cache && apache2-foreground"
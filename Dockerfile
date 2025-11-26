FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev sqlite3 \
    && docker-php-ext-install pdo pdo_mysql zip gd

# install redis extension
RUN pecl install redis && docker-php-ext-enable redis

# install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

RUN cp .env.example .env && php artisan key:generate

EXPOSE 9000
CMD ["php-fpm"]

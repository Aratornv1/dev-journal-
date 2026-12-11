# For local development. PHP-FPM runs the code; nginx (see docker-compose.yml) serves the site.
FROM php:8.5-fpm

# unzip and git are for Composer, libpq-dev for the PostgreSQL extension
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip git libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /var/lib/apt/lists/*

# Take Composer from its official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Dependencies first: Docker reuses this layer while these two files do not change
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-interaction

# Then the application code
COPY . .
RUN composer dump-autoload

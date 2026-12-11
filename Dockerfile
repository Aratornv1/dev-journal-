# For local development: it runs the built-in PHP server.
FROM php:8.5-cli

# Composer needs these to download and unpack packages
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip git libpq-dev \
    && docker-php-ext-install pdo_pgsql \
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

EXPOSE 8000

# Create the database file, build the tables, start the server
CMD ["sh", "-c", "touch database/database.sqlite && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000 --no-reload"]

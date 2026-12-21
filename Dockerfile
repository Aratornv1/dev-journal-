# For local development. PHP-FPM runs the code; nginx (see docker-compose.yml) serves the site.
FROM php:8.5-fpm

# unzip and git are for Composer, libpq-dev for PostgreSQL, the image libraries for the cover pictures
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip git libpq-dev libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_pgsql gd exif \
    && rm -rf /var/lib/apt/lists/*

# Take Composer from its official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Node builds the frontend. It lives in the PHP image because the build also runs artisan (Wayfinder)
COPY --from=node:24-slim /usr/local/bin/node /usr/local/bin/node
COPY --from=node:24-slim /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -s /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm

WORKDIR /app

# Dependencies first: Docker reuses this layer while these two files do not change
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-interaction
COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund

# Then the application code
COPY . .
RUN composer dump-autoload

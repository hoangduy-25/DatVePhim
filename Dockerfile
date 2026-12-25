# Stage 1: Base PHP 8.4 + extensions (shared by vendor & final runtime stages)
FROM php:8.4-fpm-alpine AS php-base

RUN apk add --no-cache \
        ca-certificates \
        curl \
        bash \
    && update-ca-certificates

COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        zip \
        opcache

WORKDIR /var/www/html

# Stage 2: Install production Composer dependencies
FROM php-base AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install \
        --no-dev \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-scripts \
        --no-progress

COPY . .
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative \
    && php artisan package:discover --ansi

# Stage 3: Build frontend assets (Vite + Tailwind CSS v4)
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json* ./
RUN if [ -f package-lock.json ]; then npm ci --no-audit --no-fund; else npm install --no-audit --no-fund; fi

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
# Copy vendor from Stage 2 so Tailwind v4 @source can scan Laravel pagination Blade views
COPY --from=vendor /var/www/html/vendor ./vendor

RUN npm run build

# Stage 4: Final production image (PHP 8.4-FPM + Nginx + OPcache)
FROM php-base AS runtime

RUN apk add --no-cache \
        nginx \
        gettext

WORKDIR /var/www/html

# Copy application source, Composer vendor, and built frontend assets
COPY . .
COPY --from=vendor /var/www/html/vendor ./vendor
COPY --from=vendor /var/www/html/bootstrap/cache ./bootstrap/cache
COPY --from=frontend /app/public/build ./public/build

# Copy Docker configs
COPY docker/php.ini /usr/local/etc/php/conf.d/99-production.ini
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-production.conf
COPY docker/nginx.conf /etc/nginx/templates/default.conf.template
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

# Prepare writable directories and permissions
RUN mkdir -p \
        storage/app/public \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        /run/nginx \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwx storage bootstrap/cache \
    && chmod +x /usr/local/bin/entrypoint.sh

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

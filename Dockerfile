# syntax=docker/dockerfile:1

# Build Composer dependencies in a separate stage so the final image stays small.
FROM composer:2 AS vendor

WORKDIR /app

# Install production Composer dependencies first for better Docker layer caching.
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader

# Copy the Laravel app after dependency installation, then run Laravel discovery.
COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi


# Runtime image: PHP 8.3 + Apache is simple and compatible with Render's Docker runtime.
FROM php:8.3-apache-bookworm

# Render provides PORT at runtime. 8080 is a safe local default for docker run.
ENV PORT=8080 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=file \
    CACHE_STORE=file \
    QUEUE_CONNECTION=sync

# Install PHP extensions commonly needed by Laravel and enable Apache rewrite support.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libicu-dev \
        libonig-dev \
        libsqlite3-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install \
        intl \
        mbstring \
        pdo_mysql \
        pdo_sqlite \
        zip \
    && a2enmod rewrite headers expires \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Apache is configured to serve Laravel only from /public.
COPY docker/apache/ports.conf /etc/apache2/ports.conf
COPY docker/apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# Bring in the app and vendor directory from the Composer stage.
COPY --from=vendor /app /var/www/html

# Laravel needs these directories writable at runtime for logs, cache, sessions, and compiled views.
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

COPY docker/start.sh /usr/local/bin/start-container
RUN chmod +x /usr/local/bin/start-container

EXPOSE 8080

ENTRYPOINT ["start-container"]
CMD ["apache2-foreground"]

# Stage 1: Composer dependencies
FROM dunglas/frankenphp:1-php8.4-bookworm AS dependencies
RUN install-php-extensions pdo_pgsql pgsql intl zip bcmath opcache pcntl
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

# Stage 2: Build frontend assets (requires vendor/ for Tailwind v4 to scan livewire/flux stubs)
FROM node:22-bookworm-slim AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=dependencies /app/vendor /app/vendor
RUN npm run build

# Stage 3: Runtime image
FROM dunglas/frankenphp:1-php8.4-bookworm AS runtime
RUN install-php-extensions pdo_pgsql pgsql intl zip bcmath opcache pcntl
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Enable production PHP configuration, hide PHP version, and raise upload limits (supports 5 MB+ Filament uploads)
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "expose_php = Off\nupload_max_filesize = 10M\npost_max_size = 25M\nmemory_limit = 256M\nmax_file_uploads = 20\nmax_execution_time = 60\n" > "$PHP_INI_DIR/conf.d/99-app.ini"

# Copy application source and build artifacts
COPY . /app
COPY --from=dependencies /app/vendor /app/vendor
COPY --from=frontend /app/public/build /app/public/build

# Publish Filament assets and finalize classmap
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && php artisan filament:assets

# Ensure writable storage and cache directories
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/app/private \
    storage/app/public \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Copy FrankenPHP/Caddy configuration
COPY Caddyfile /etc/caddy/Caddyfile

ENV PORT=80
ENV SERVER_NAME=:80

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

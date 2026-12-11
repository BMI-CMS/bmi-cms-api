# syntax=docker/dockerfile:1
# ------------------------------------------------------------
# Laravel 12 + PHP 8.3 (FPM) + Nginx
# One Dockerfile, two images:
#   target "app" -> PHP-FPM (runs Laravel, queue worker)
#   target "web" -> Nginx (serves public/ and forwards PHP to app)
# ------------------------------------------------------------

# ---------- 1) Composer dependencies ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction \
    --ignore-platform-reqs

# ---------- 2) Frontend assets (Vite) ----------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# ---------- 3) PHP-FPM application image ----------
FROM php:8.3-fpm-alpine AS app

# PHP extensions Laravel + MySQL need
COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions pdo_mysql bcmath gd intl opcache pcntl zip exif \
    && apk add --no-cache su-exec

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY docker/php/custom.ini "$PHP_INI_DIR/conf.d/zz-custom.ini"

WORKDIR /var/www/html

COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build
RUN chmod -R a+rX /var/www/html     

RUN composer dump-autoload --optimize --no-dev --no-interaction \
    && mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
                storage/framework/views storage/logs bootstrap/cache \
    && ln -sfn ../storage/app/public public/storage \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
# strip Windows line endings just in case, then make executable
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint && chmod +x /usr/local/bin/entrypoint

EXPOSE 9000
ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# ---------- 4) Nginx web image ----------
FROM nginx:1.27-alpine AS web
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=app /var/www/html/public /var/www/html/public
EXPOSE 80

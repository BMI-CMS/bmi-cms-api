
FROM php:8.4-fpm-alpine

COPY --from=mlocati/php-extension-installer:latest \
    /usr/bin/install-php-extensions \
    /usr/local/bin/

RUN install-php-extensions \
    pdo_mysql \
    bcmath \
    gd \
    intl \
    opcache \
    pcntl \
    zip \
    exif \
    redis

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apk add --no-cache \
    bash \
    git \
    curl \
    unzip \
    linux-headers

WORKDIR /var/www/html

CMD ["php-fpm"]

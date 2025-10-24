# PHP-FPM for Laravel
FROM php:8.2-fpm-alpine

# Install system deps and PHP extensions
RUN apk add --no-cache \
    bash git curl unzip libzip-dev oniguruma-dev icu-dev libpng-dev libjpeg-turbo-dev freetype-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo pdo_mysql mbstring intl bcmath zip gd exif \
 && apk add --no-cache shadow \
 && usermod -u 1000 www-data || true \
 && groupmod -g 1000 www-data || true

# Install Composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Allow controlling dev deps during build
ARG COMPOSER_NO_DEV=0
ENV COMPOSER_NO_DEV=${COMPOSER_NO_DEV}

# Do NOT install composer deps during build (Option A). We'll install on the host
# and share vendor/ via bind mount. Still copy manifests for completeness.
COPY composer.json composer.lock* ./

# Ensure opcache/dev settings optional
RUN printf "upload_max_filesize=64M\npost_max_size=64M\nmemory_limit=512M\nmax_execution_time=300\n" > /usr/local/etc/php/conf.d/zz-dev.ini

# Default command will be provided by docker-compose
CMD ["php-fpm"]

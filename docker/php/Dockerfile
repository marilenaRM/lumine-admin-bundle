# syntax=docker/dockerfile:1
FROM php:8.4-fpm-alpine

RUN --mount=type=cache,target=/var/cache/apk \
    apk add \
        git \
        freetype-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libpq-dev \
        libzip-dev \
        unzip \
        zip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-configure intl \
    && docker-php-ext-install \
        gd \
        intl \
        opcache \
        pdo \
        pdo_pgsql \
        zip

RUN --mount=type=cache,target=/var/cache/apk \
    apk add $PHPIZE_DEPS \
    && pecl install pcov \
    && docker-php-ext-enable pcov

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/php/php.ini /usr/local/etc/php/conf.d/app.ini

# The php service runs under the host UID (see docker-compose.yml's `user:`),
# and Docker initialises a fresh composer_cache volume from this directory's
# content, owner and mode, so make it writable by any UID.
RUN mkdir -p /composer && chmod 1777 /composer

WORKDIR /srv

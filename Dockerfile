ARG PHP_VERSION=8.0
ARG OTEL_EXT_VERSION=1.0.0

FROM php:${PHP_VERSION}-cli

ARG OTEL_EXT_VERSION
ARG COMPOSER_FILE=composer-80.json

RUN apt-get update && apt-get install -y \
    autoconf gcc make unzip \
    && pecl channel-update pecl.php.net \
    && pecl install opentelemetry-${OTEL_EXT_VERSION} \
    && apt-get clean

COPY php.ini /usr/local/etc/php/conf.d/otel.ini

ENV OTEL_PHP_AUTOLOAD_ENABLED=true

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer-80.json composer-82.json ./
RUN cp ${COMPOSER_FILE} composer.json && composer update --no-dev --no-interaction

COPY . .

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "index.php"]

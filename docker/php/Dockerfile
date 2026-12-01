FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends git libzip-dev \
    && docker-php-ext-install -j"$(nproc)" bcmath zip pcntl sockets \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer/composer:2-bin /composer /usr/bin/composer

RUN mkdir -m 0777 /.composer
ENV PATH=/var/www/html/bin:/var/www/html/vendor/bin:$PATH

FROM php:8.6-cli

# mbstring は PHPUnit が、unzip は Composer が使う
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j"$(nproc)" mbstring

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

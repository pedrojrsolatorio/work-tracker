FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./

RUN corepack enable \
    && corepack prepare pnpm@12.21.0 --activate \
    && pnpm install --frozen-lockfile

COPY . .

RUN pnpm run build


FROM php:8.3-fpm-alpine AS app

WORKDIR /var/www/html

RUN apk add --no-cache \
        bash \
        curl \
        libzip-dev \
        oniguruma-dev \
        zip \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        bcmath \
        zip \
    && docker-php-ext-enable opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . .

COPY --from=assets /app/public/build public/build

RUN composer install \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --optimize-autoloader \
        --no-scripts \
    && php artisan package:discover --no-interaction || true

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod 775 storage bootstrap/cache

EXPOSE 9000

ENTRYPOINT ["/bin/sh", "/usr/local/bin/entrypoint.sh"]

CMD ["php-fpm"]
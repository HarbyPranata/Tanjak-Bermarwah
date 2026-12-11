
# Build frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json ./
RUN npm install

COPY . .
RUN npm run build

# Laravel PHP application
FROM serversideup/php:8.3-fpm-nginx

USER root

# Install MySQL PHP extension
RUN install-php-extensions pdo_mysql pdo_pgsql

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .

# Copy compiled frontend assets
COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build

# Set Laravel permissions
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

ENV NGINX_HTTP_PORT=10000

USER www-data

# Install Laravel dependencies
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

EXPOSE 10000

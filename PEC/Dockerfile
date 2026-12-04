# Etapa 1: Compilar CSS y JavaScript con Vite
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY . .
RUN npm run build


# Etapa 2: Preparar Laravel con PHP
FROM php:8.3-cli

# 1. Instalar dependencias del sistema y extensiones obligatorias de Laravel (incluyendo bcmath)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql zip bcmath mbstring exif pcntl gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

# 2. Instalar dependencias evitando que artisan falle si aún no existe el archivo .env
RUN composer install --no-dev --no-scripts --optimize-autoloader --no-interaction \
    && composer dump-autoload --optimize --no-dev --no-scripts

# Copiar los archivos CSS y JavaScript compilados
COPY --from=frontend /app/public/build ./public/build

# Asegurar permisos y carpetas necesarias de Laravel
RUN mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "php artisan package:discover --ansi && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
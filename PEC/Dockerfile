# Etapa 2: Preparar Laravel con PHP
FROM php:8.3-cli

# Instalar dependencias del sistema y extensiones de PHP
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring zip gd bcmath intl pcntl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar primero solo los archivos de Composer para aprovechar la caché
COPY composer.json composer.lock ./

# Instalar dependencias sin ejecutar scripts todavía y sin límite de memoria
RUN COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --no-scripts --optimize-autoloader --no-interaction

# Copiar el resto del proyecto
COPY . .

# Copiar los archivos compilados de Vite
COPY --from=frontend /app/public/build ./public/build

# Ejecutar scripts de Laravel ahora que todo el código está presente
RUN composer dump-autoload --optimize \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]
# --- ETAPA 1: Frontend (Node) ---
FROM node:22-alpine AS frontend
WORKDIR /app

# Cambia package*.json por PEC/package*.json
COPY PEC/package*.json ./
RUN npm install

# Cambia el primer punto por PEC/
COPY PEC/ .
RUN npm run build

# --- ETAPA 2: Backend (PHP) ---
FROM php:8.2-cli
# ... (tus comandos apt-get y docker-php-ext-install quedan igual) ...

# Instala dependencias necesarias del sistema (git y unzip suelen ser requeridos por Composer)
RUN apt-get update && apt-get install -y git unzip

# Copia Composer desde su imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Cambia el primer punto (o composer.json) por PEC/
COPY PEC/ .

# ... (el resto de tu Dockerfile con composer install y CMD queda igual) ...

RUN composer install --no-dev --optimize-autoloader --no-interaction

# Copiar los archivos CSS y JavaScript compilados
COPY --from=frontend /app/public/build ./public/build

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "php artisan serve --host=0.0.0.0 --port=${PORT:-10000}"]

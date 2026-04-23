# syntax=docker/dockerfile:1
FROM php:8.2-cli-alpine

RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libzip-dev \
    libxml2-dev \
    mariadb-dev \
    oniguruma-dev \
    pkgconf \
    zlib-dev \
    nodejs \
    npm \
    make \
    g++ \
    python3 \
    zip \
    unzip

RUN docker-php-ext-install pdo pdo_mysql bcmath xml zip intl
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

WORKDIR /var/www/html

COPY . ./

# Instalar dependencias PHP
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress

# Instalar dependencias Node (npm)
RUN npm install --legacy-peer-deps

# Compilar assets con Vite (Tailwind CSS v4)
RUN npm run build

# Crear .env si no existe
RUN if [ ! -f .env ]; then cp .env.example .env; fi

# Generar clave de la app
RUN php artisan key:generate || true

# Crear directorios necesarios
RUN mkdir -p storage/framework/views storage/framework/cache storage/logs

# Cache de configuración
RUN php artisan config:cache || true
RUN php artisan route:cache || true

# Permisos correctos para almacenamiento y público
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public

EXPOSE 8080

# Script de entrada que maneja migraciones
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

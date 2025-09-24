# ------------------ IMAGE PHP-FPM ------------------
FROM php:8.2-fpm

# ------------------ DÉPENDANCES SYSTÈME ------------------
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libonig-dev \
    libzip-dev \
    curl \
    mariadb-client \
    zip \
    netcat-openbsd \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libxpm-dev \
    libicu-dev \
    g++ \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install gd pdo_mysql mbstring zip bcmath intl opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# ------------------ INSTALLER COMPOSER ------------------
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# ------------------ TRAVAIL DANS /var/www/html ------------------
WORKDIR /var/www/html

# Copier le projet Laravel
COPY . .

# ------------------ INSTALLER DÉPENDANCES PHP ------------------
RUN composer install --no-dev --optimize-autoloader --prefer-dist

# ------------------ DROITS LECTURE / ÉCRITURE ------------------
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# ------------------ EXPOSER PORT ------------------
EXPOSE 9000

# ------------------ COMMANDE PAR DÉFAUT ------------------
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

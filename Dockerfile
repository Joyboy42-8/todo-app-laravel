# Étape 1 : PHP + extensions
FROM php:8.2-fpm

# Installer dépendances système
RUN apt-get update && apt-get install -y \
    git unzip curl libpng-dev libonig-dev libxml2-dev zip libzip-dev npm \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd zip

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www

# Copier les fichiers essentiels
COPY composer.json composer.lock ./
COPY package.json package-lock.json ./

# Installer les dépendances PHP et JS
RUN composer install --no-dev --optimize-autoloader
RUN npm install && npm run build

# Copier le reste du projet
COPY . .

# Permissions Laravel
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Exposer le port que Render fournira
ENV PORT 10000
EXPOSE $PORT

# Commande pour démarrer Laravel
CMD php artisan serve --host=0.0.0.0 --port=$PORT

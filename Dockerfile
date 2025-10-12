# -------------------------------
    # Étape 1 : PHP + extensions
    # -------------------------------
    FROM php:8.2-fpm
    
    # Installer dépendances système + PostgreSQL
    RUN apt-get update && apt-get install -y \
        git unzip curl libpng-dev libonig-dev libxml2-dev zip libzip-dev libpq-dev \
        && docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd zip
    
    # Installer Composer
    COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
    
    # Définir le répertoire de travail
    WORKDIR /var/www
    
    # -------------------------------
    # Étape 2 : Copier fichiers PHP
    # -------------------------------
    COPY composer.json composer.lock ./
    
    # Installer les dépendances PHP
    RUN composer install --no-dev --optimize-autoloader
    
    # -------------------------------
    # Étape 3 : Copier le reste du projet
    # -------------------------------
    COPY . .
    
    # Permissions Laravel
    RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
        && chmod -R 775 /var/www/storage /var/www/bootstrap/cache
    
    # -------------------------------
    # Étape 4 : Exposer le port fourni par Render
    # -------------------------------
    ENV PORT 10000
    EXPOSE $PORT
    
    # -------------------------------
    # Étape 5 : Lancer Laravel
    # -------------------------------
    CMD php artisan serve --host=0.0.0.0 --port=$PORT
    
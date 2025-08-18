FROM serversideup/php:8.2-fpm

# ⬇️ Passer en root pour installer les extensions et composer
USER root

# 🧱 Installer les extensions nécessaires
RUN apt-get update && apt-get install -y libicu-dev unzip \
    && docker-php-ext-install intl exif opcache

# 🧰 Installer composer (si pas déjà présent)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# 📁 Créer et configurer le dossier de travail
WORKDIR /var/www/html

# 🔄 Copier uniquement les fichiers nécessaires pour composer en premier (optimisation du cache Docker)
COPY composer.json composer.lock ./

# 📦 Installer les dépendances PHP
RUN composer install --no-dev --optimize-autoloader

# 🔁 Copier tout le code maintenant
COPY . .

# 🛠 Corriger les permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R ug+rwX storage bootstrap/cache

# 🔽 Revenir à l'utilisateur www-data pour exécuter Laravel (worker, reverb, etc.)
USER www-data

# ✅ Le conteneur est prêt à exécuter Artisan

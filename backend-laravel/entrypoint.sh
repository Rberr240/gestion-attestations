#!/bin/sh

echo "⏳ Attente de la base de données..."
while ! nc -z $DB_HOST $DB_PORT; do
    sleep 2
done

echo "🚀 Lancement des migrations + seed si nécessaire..."
# Ne pas faire migrate:fresh à chaque démarrage, juste migrate
php artisan migrate --force

echo "🌍 Démarrage du serveur PHP-FPM..."
# Le serveur PHP-FPM sera utilisé par Nginx, pas artisan serve
php-fpm

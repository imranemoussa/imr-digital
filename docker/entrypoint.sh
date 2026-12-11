#!/bin/sh
# Démarrage du conteneur : prépare le stockage, attend la base, applique les
# migrations, charge le contenu initial au premier lancement et met en cache.
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "ERREUR : APP_KEY n'est pas défini. Générez-en une avec :"
    echo "  docker compose run --rm app php artisan key:generate --show"
    exit 1
fi

export PHP_OPCACHE_VALIDATE_TIMESTAMPS="${PHP_OPCACHE_VALIDATE_TIMESTAMPS:-0}"

# Le volume de stockage peut être vide au premier lancement.
mkdir -p storage/app/public storage/app/private/backups storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
    echo "Attente de la base de données ${DB_HOST}:${DB_PORT:-3306}…"
    i=0
    until php -r "try { new PDO('mysql:host=${DB_HOST};port=${DB_PORT:-3306}', '${DB_USERNAME}', getenv('DB_PASSWORD')); } catch (Throwable \$e) { exit(1); }" 2>/dev/null; do
        i=$((i + 1))
        [ "$i" -ge 60 ] && echo "Base de données injoignable." && exit 1
        sleep 2
    done
fi

php artisan storage:link --force >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Contenu initial (logiciels, services, compte admin) au tout premier lancement.
if [ "${AUTO_SEED:-true}" = "true" ]; then
    php artisan site:install
fi

php artisan optimize
php artisan filament:optimize >/dev/null 2>&1 || true
chown -R www-data:www-data storage bootstrap/cache

exec "$@"

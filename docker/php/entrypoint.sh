#!/bin/sh
# Start kontejneru: zapisovatelné adresáře, composer install, php-fpm.
set -e
cd /var/www/html

mkdir -p temp log
chown -R app:app temp log 2>/dev/null || true

if [ ! -f vendor/autoload.php ]; then
	echo "Instaluji závislosti (composer install)..."
	su app -s /bin/sh -c "composer install --no-interaction --prefer-dist"
fi

exec "$@"

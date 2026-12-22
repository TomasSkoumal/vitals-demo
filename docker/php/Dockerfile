FROM php:8.5-fpm

RUN apt-get update \
	&& apt-get install -y --no-install-recommends git unzip curl libzip-dev \
	&& docker-php-ext-install zip \
	&& apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# php-fpm i CLI běží pod uid 1000, aby log/ a temp/ patřily uživateli na hostu
RUN useradd -u 1000 -m app \
	&& sed -i 's/^user = www-data/user = app/; s/^group = www-data/group = app/' /usr/local/etc/php-fpm.d/www.conf

COPY entrypoint.sh /usr/local/bin/demo-entrypoint
RUN chmod +x /usr/local/bin/demo-entrypoint

WORKDIR /var/www/html
ENTRYPOINT ["demo-entrypoint"]
CMD ["php-fpm"]

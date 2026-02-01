FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev zip unzip git \
 && docker-php-ext-install pdo pdo_pgsql pgsql zip \
 && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/php.ini

WORKDIR /var/www/html
COPY . .

RUN chown -R www-data:www-data /var/www/html/application/cache \
    /var/www/html/application/logs

EXPOSE 80
CMD ["apache2-foreground"]

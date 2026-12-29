FROM php:8.3-apache
RUN apt-get update && apt-get install -y libpq-dev libonig-dev && docker-php-ext-install pdo_pgsql mbstring && rm -rf /var/lib/apt/lists/*
COPY . /var/www/html/
COPY apache.conf /etc/apache2/conf-enabled/kinoyabax.conf
ENV PORT=10000
CMD sed -i "s/Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf && sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-enabled/000-default.conf && apache2-foreground

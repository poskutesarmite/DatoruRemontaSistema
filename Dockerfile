
FROM php:8.4-apache

# Uzstādām SQLite atbalstu PHP
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# Apache darbojas uz Render porta 10000
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf

RUN sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

# Datubāzes faila atrašanās vieta
ENV DB_PATH=/var/www/html/database/datoru_remonts.db

# Iekopējam projekta failus
COPY . /var/www/html/

# Sagatavojam datubāzes mapi
RUN mkdir -p /var/www/html/database \
    && chown -R www-data:www-data /var/www/html/database \
    && chmod 775 /var/www/html/database

# Izveidojam datubāzi ar Apache lietotāja tiesībām
CMD ["sh", "-c", "chown -R www-data:www-data /var/www/html/database && chmod 775 /var/www/html/database && su -s /bin/sh www-data -c 'php /var/www/html/database/setup.php' && apache2-foreground"]

EXPOSE 10000
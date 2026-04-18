FROM php:8.2-apache

# Enable Apache mod_rewrite (useful for friendly URLs)
RUN a2enmod rewrite

# Install SQLite extensions required by PHP
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Copy all project files to Apache's document root
COPY . /var/www/html/

# Set correct permissions so PHP can read/write the database.sqlite
RUN chown -R www-data:www-data /var/www/html/

EXPOSE 80

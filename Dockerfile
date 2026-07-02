FROM php:8.3-apache

# Enable Apache rewrite module
RUN a2enmod rewrite

# Install useful PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Allow .htaccess overrides
RUN sed -i 's/AllowOverride None/AllowOverride All/g' \
    /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
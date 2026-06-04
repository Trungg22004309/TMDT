FROM php:8.1-fpm

RUN docker-php-ext-install pdo pdo_mysql
WORKDIR /var/www
COPY . .
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install

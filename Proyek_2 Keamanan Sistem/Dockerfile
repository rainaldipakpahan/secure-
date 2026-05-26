FROM php:8.2-apache

RUN docker-php-ext-install mysqli

COPY ./src/ /var/www/html/
COPY ./apache/000-default.conf /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite
FROM php:8.1-apache

RUN apt-get update && apt-get install -y libgd-dev && docker-php-ext-configure gd --with-jpeg --with-freetype && docker-php-ext-install gd

COPY src/ /var/www/html/
COPY flag.txt /

EXPOSE 80

RUN chown -R root:root /var/www/html
RUN chmod -R 555 /var/www/html
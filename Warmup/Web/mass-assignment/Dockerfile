FROM php:8.1-apache

RUN apt-get update && apt-get install -y gcc

COPY index.php /var/www/html/
COPY style.css /var/www/html/
COPY flag.txt /

EXPOSE 80

RUN chown -R root:root /var/www/html
RUN chmod -R 555 /var/www/html
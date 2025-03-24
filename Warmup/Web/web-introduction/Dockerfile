FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    nginx \
    default-mysql-client \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_mysql mysqli zip

COPY ./nginx.conf /etc/nginx/nginx.conf
COPY ./flag.txt /flag.txt

RUN chmod 644 /flag.txt
RUN mkdir -p /var/www/html/files
RUN echo "This is a sample file in the files directory" > /var/www/html/files/sample.txt

WORKDIR /var/www/html

EXPOSE 80

COPY ./start.sh /start.sh
RUN chmod +x /start.sh

ENTRYPOINT ["/start.sh"]
FROM php:8.3.0-fpm

USER root

RUN apt-get update && apt-get install -y \
    build-essential libpng-dev libonig-dev libjpeg62-turbo-dev libfreetype6-dev libzip-dev zip vim unzip git libcurl4-openssl-dev libxml2-dev openssl curl pkg-config libssl-dev supervisor \
    && docker-php-ext-install -j$(nproc) mbstring exif pcntl bcmath gd sockets zip && docker-php-ext-enable sockets mbstring exif pcntl bcmath gd zip \
    && pecl uninstall mongodb || true && pecl install mongodb && docker-php-ext-enable mongodb

RUN pecl install xdebug && docker-php-ext-enable xdebug

#RUN rm -rf /var/lib/apt/lists/*
RUN mkdir -p /etc/supervisor/logs
COPY ./supervisor/supervisord.conf /etc/supervisor/supervisord.conf
COPY . /var/www/html
WORKDIR /var/www/html
# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN chown -R www-data:www-data /var/www/html
USER www-data
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
EXPOSE 9000 9003

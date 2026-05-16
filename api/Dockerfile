FROM php:8.3-fpm-alpine

COPY --from=composer:2.9.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html/docker_compose_practice/api

CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
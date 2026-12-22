FROM wordpress:php8.3-apache
RUN pecl install redis >/dev/null && docker-php-ext-enable redis
RUN a2enmod rewrite >/dev/null

FROM php:8.2-fpm
COPY php.ini /usr/local/etc/php/

# Install system dependencies
RUN apt-get update && apt-get install -y \
    zlib1g-dev \
    mariadb-client \
    vim \
    libzip-dev \
    gnupg \
    curl \
    nodejs \
    npm \
    libpq-dev \
    libicu-dev \
    && docker-php-ext-install pdo pdo_pgsql intl

# Install PHP extensions
RUN docker-php-ext-install zip pdo_mysql

# Update npm to latest
RUN npm install -g n && \
    n stable && \
    npm install -g npm@latest

# Composer install
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
RUN php composer-setup.php
RUN php -r "unlink('composer-setup.php');"
RUN mv composer.phar /usr/local/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER 1
ENV COMPOSER_HOME /composer
ENV PATH $PATH:/composer/vendor/bin

WORKDIR /var/www

RUN composer global require "laravel/installer"

# Create docs directory and set permissions
RUN chmod 777 /var/www

# Set up entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint
RUN chmod +x /usr/local/bin/docker-entrypoint

# RUN composer install

ENTRYPOINT ["docker-entrypoint"]
CMD ["php-fpm"]
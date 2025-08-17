FROM php:8.4-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libicu-dev libzip-dev libpng-dev zip libxml2-dev osmium-tool \
    && docker-php-ext-install pdo pdo_pgsql pgsql intl opcache zip xml gd

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash \
    && mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

# Set working directory
WORKDIR /var/www/symfony

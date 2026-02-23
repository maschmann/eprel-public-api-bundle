FROM php:8.4-cli-alpine

# Install system dependencies
RUN apk add --no-cache 
    git 
    unzip 
    linux-headers 
    $PHPIZE_DEPS 
    && pecl install xdebug 
    && docker-php-ext-enable xdebug 
    && apk del $PHPIZE_DEPS

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Setup working directory
WORKDIR /app

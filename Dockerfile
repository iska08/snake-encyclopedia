FROM php:8.3-fpm

WORKDIR /var/www

# Install dependensi sistem dan PHP extension
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl \
    libonig-dev \
    libxml2-dev \
    libzip-dev

RUN apt-get clean && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath gd

# Copy Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy seluruh source code
COPY . /var/www

# Atur permission storage & cache
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

# Atur permission executable untuk entrypoint script
RUN chmod +x /var/www/docker-entrypoint.sh

# Expose Port PHP-FPM (9000) dan Reverb WebSocket (8080)
EXPOSE 9000 8080

ENTRYPOINT ["/var/www/docker-entrypoint.sh"]
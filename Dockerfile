# Gunakan PHP 8.3 + Composer
FROM php:8.3-fpm

# Install dependencies sistem + PHP extensions + Redis extension
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev zip curl \
    nodejs npm \
    && docker-php-ext-install pdo pdo_pgsql zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy project
COPY . .

# copy .env
RUN cp .env.example .env || true

# Install PHP dependencies
RUN composer install --no-interaction --prefer-dist

# Generate APP_KEY
RUN php artisan key:generate --force

# Install Node dependencies & build assets
RUN npm install && npm run build

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/.env \
    && chmod 664 /var/www/html/.env

# Expose port
EXPOSE 9000

# Untuk production:
# CMD ["php-fpm"]

# Untuk dev:
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=9000"]

FROM php:8.2-fpm-alpine

WORKDIR /var/www

RUN apk add --no-cache bash curl git unzip libzip-dev oniguruma-dev \
  nodejs npm yarn icu-dev zlib-dev libpng-dev libjpeg-turbo-dev freetype-dev libxml2-dev

RUN docker-php-ext-configure zip \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install pdo pdo_mysql zip mbstring exif gd intl xml bcmath opcache

COPY --from=composer:2.7.2 /usr/bin/composer /usr/bin/composer

# Copy seluruh source code terlebih dahulu (HARUS sebelum composer install)
COPY . .

# Install dependency PHP & JS
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm ci --no-audit --progress=false

# Build frontend dengan vite
RUN npm run build

# Permission
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]

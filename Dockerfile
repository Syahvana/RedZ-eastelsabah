FROM php:8.2-apache

# 1. Pasang perisian sokongan asas (termasuk SQLite)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    sqlite3 \
    libsqlite3-dev

# 2. Pasang sambungan PHP (termasuk pdo_sqlite)
RUN docker-php-ext-install pdo_mysql pdo_sqlite mbstring exif pcntl bcmath gd

# 3. Aktifkan Apache Rewrite Module
RUN a2enmod rewrite

# 4. Pasang Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Tetapkan folder kerja & salin kod projek
WORKDIR /var/www/html
COPY . .

# 6. Cipta fail .env jika tiada
RUN cp .env.example .env || true

# 7. Pasang fail vendor/pustaka Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 8. Cipta fail pangkalan data SQLite & jalankan migration
RUN touch /var/www/html/database/database.sqlite
RUN chown -R www-data:www-data /var/www/html/database
RUN php artisan migrate --force || true

# 9. Tetapkan laluan laman utama ke folder public/
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/conf-available/*.conf

# 10. Kebenaran folder storage
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80
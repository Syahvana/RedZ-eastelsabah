FROM php:8.2-apache

# 1. Pasang perisian sokongan asas
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# 2. Pasang sambungan PHP untuk Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# 3. Aktifkan Apache Rewrite Module
RUN a2enmod rewrite

# 4. Pasang Composer di dalam Docker
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Tetapkan folder kerja & salin kod projek
WORKDIR /var/www/html
COPY . .

# 6. Cipta fail .env jika tiada
RUN cp .env.example .env || true

# 7. Pasang fail vendor/pustaka Laravel
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 8. Tetapkan laluan laman utama ke folder public/
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/conf-available/*.conf

# 9. Tetapkan kebenaran folder storage Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache || true

EXPOSE 80

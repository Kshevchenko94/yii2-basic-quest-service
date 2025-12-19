# Dockerfile
FROM php:8.4-fpm

# Установка зависимостей
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring zip intl opcache

# Установка расширений PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Копирование файлов приложения
WORKDIR /app
COPY . .

# Настройка прав доступа
RUN chown -R www-data:www-data /app


# Открываем порт для FPM
EXPOSE 9000

# Запуск PHP-FPM
CMD ["php-fpm"]

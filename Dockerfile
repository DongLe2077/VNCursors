FROM php:8.2-cli

# Cài đặt các thư viện cần thiết cho hệ điều hành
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

# Xóa cache apt
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Cài đặt PHP extensions (bao gồm sqlite)
RUN docker-php-ext-install pdo_sqlite mbstring exif pcntl bcmath gd

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Đặt thư mục làm việc
WORKDIR /app

# Copy toàn bộ code vào container
COPY . /app

# Chạy lệnh Build (Tải vendor)
RUN composer install --no-interaction --optimize-autoloader

# Chạy tạo database và chạy lệnh Migrate
RUN touch database/database.sqlite
RUN php artisan migrate --force --seed
RUN php artisan storage:link

# Mở cổng 10000 (khớp với lệnh serve)
EXPOSE 10000

# Chạy Start Command của bạn
CMD ["php", "artisan", "serve", "--host", "0.0.0.0", "--port", "10000"]

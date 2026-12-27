FROM php:8.4-cli

# Install ekstensi PHP untuk PostgreSQL, zip, dan Node.js untuk build Tailwind CSS
RUN apt-get update && apt-get install -y \
    git curl unzip libpq-dev libzip-dev libonig-dev \
    && docker-php-ext-install pdo_pgsql pgsql zip bcmath \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin source code project
COPY . .

# Install dependency PHP & compile Tailwind CSS (Vite)
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci \
    && npm run build \
    && rm -rf node_modules

RUN chmod +x docker/start.sh

EXPOSE 10000

CMD ["bash", "docker/start.sh"]

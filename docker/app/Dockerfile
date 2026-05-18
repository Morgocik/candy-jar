FROM composer:2 AS composer
FROM dunglas/frankenphp:php8.4-bookworm

LABEL maintainer="Candy Jar Project"

# System dependencies required for PHP extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpq-dev \
    libicu-dev \
    libzip-dev \
 && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
# install-php-extensions is bundled with FrankenPHP / official PHP images
RUN install-php-extensions \
    pdo_pgsql \
    intl \
    zip \
    opcache \
    xdebug

# Copy Composer binary from official image
COPY --from=composer /usr/bin/composer /usr/bin/composer

# Use development php.ini defaults
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Copy custom PHP config (opcache, app limits)
COPY docker/app/conf.d/ $PHP_INI_DIR/conf.d/

# Copy Caddy configuration
COPY docker/app/Caddyfile /etc/caddy/Caddyfile

# Create a system user to match the host UID, ensuring proper file permissions and a home directory for Bash/Composer cache
RUN groupadd -g 1000 app && \
    useradd -u 1000 -g app -m -s /bin/bash app && \
    mkdir -p /home/app/.composer/cache && \
    chown -R app:app /home/app


WORKDIR /app

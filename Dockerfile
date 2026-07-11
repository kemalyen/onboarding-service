FROM serversideup/php:8.5-fpm-nginx

# Switch to root to install extensions
USER root

RUN apt-get update && apt-get install -y \
    vim \ 
    git \
    curl \
    unzip \
    zip \
    supervisor \
    && rm -rf /var/lib/apt/lists/*

# Install any PHP extension easily
RUN install-php-extensions mongodb

# Switch back to unprivileged user
USER www-data


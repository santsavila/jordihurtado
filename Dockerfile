FROM php:8.2-apache

# Extensiones necesarias para PrestaShop 9
RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libonig-dev \
    zlib1g-dev \
    unzip \
    git \
    curl \
    default-mysql-client \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j"$(nproc)" \
    intl \
    zip \
    gd \
    mbstring \
    pdo_mysql \
    mysqli \
    soap \
    bcmath \
    opcache \
  && a2enmod rewrite headers expires remoteip \
  && apt-get clean \
  && rm -rf /var/lib/apt/lists/*

COPY docker/php/php.ini /usr/local/etc/php/conf.d/prestashop.ini
COPY docker/php/apache-prestashop.conf /etc/apache2/conf-available/prestashop.conf
COPY docker/php/docker-entrypoint.sh /usr/local/bin/prestashop-entrypoint

RUN chmod +x /usr/local/bin/prestashop-entrypoint \
  && a2enconf prestashop

# La app queda dentro de /var/www/html/prestashop.
# En docker-compose también se monta ./htdocs para poder editar en VS Code.
COPY htdocs/ /var/www/html/

WORKDIR /var/www/html/prestashop

ENTRYPOINT ["prestashop-entrypoint"]
CMD ["apache2-foreground"]

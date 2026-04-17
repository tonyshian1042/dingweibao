# PHP 7.4 + Apache with the extensions FastAdmin/ThinkPHP 5 needs.
# We pin 7.4 because it's the last PHP line that runs ThinkPHP 5 cleanly.
FROM php:7.4-apache

# Build-time proxy so apt/pecl downloads go through Julio's mihomo.
# 172.17.0.1 is the docker0 bridge gateway — i.e. the host, as seen from inside the container.
ARG HTTP_PROXY=http://172.17.0.1:7890
ARG HTTPS_PROXY=http://172.17.0.1:7890
ENV http_proxy=${HTTP_PROXY} https_proxy=${HTTPS_PROXY}

RUN apt-get update && apt-get install -y --no-install-recommends \
      libpng-dev libjpeg-dev libfreetype6-dev libzip-dev libicu-dev \
      zlib1g-dev libonig-dev unzip git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
      pdo_mysql mysqli gd zip mbstring bcmath intl opcache \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Composer — FastAdmin needs it to pull ThinkPHP and other deps at install time.
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# FastAdmin serves from public/ — point Apache's DocumentRoot there.
RUN sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!/var/www/html/public!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Allow .htaccess overrides (FastAdmin relies on RewriteRule in public/.htaccess)
RUN printf '<Directory /var/www/html/public>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
    > /etc/apache2/conf-available/fastadmin.conf \
    && a2enconf fastadmin

# Unset proxy so runtime container isn't stuck with it.
ENV http_proxy= https_proxy=

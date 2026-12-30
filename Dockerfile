FROM php:8.2-apache

# Enable GD for safe image upload validation/re-encoding (curl is already built into php:8.2-apache)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" gd \
    && rm -rf /var/lib/apt/lists/* \
    && php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'Missing curl extension\n'); exit(1); }" \
    && php -r "if (!extension_loaded('gd')) { fwrite(STDERR, 'Missing gd extension\n'); exit(1); }"

# Enable Apache modules and AllowOverride All for .htaccess protection
RUN a2enmod rewrite headers \
    && printf '<Directory /var/www/html>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\nServerName localhost\n' > /etc/apache2/conf-available/app.conf \
    && a2enconf app

# Production PHP defaults
RUN { \
        echo 'display_errors = Off'; \
        echo 'log_errors = On'; \
        echo 'error_reporting = E_ALL & ~E_NOTICE & ~E_DEPRECATED'; \
        echo 'upload_max_filesize = 8M'; \
        echo 'post_max_size = 10M'; \
        echo 'expose_php = Off'; \
    } > /usr/local/etc/php/conf.d/app.ini

WORKDIR /var/www/html
COPY . /var/www/html/

# Ensure uploads directory exists and is writable by Apache
RUN mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads \
    && rm -f /var/www/html/.env

EXPOSE 80

# Bind Apache dynamically to Render's $PORT via inline shell command (no external entrypoint script)
CMD ["sh", "-c", "PORT_NUM=${PORT:-80}; sed -ri \"s/Listen 80/Listen ${PORT_NUM}/\" /etc/apache2/ports.conf; sed -ri \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT_NUM}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]

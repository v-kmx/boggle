FROM php:8.3-apache
# normalizing url (hiding file extension)
RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT=/var/www/app/public

RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev \
    && docker-php-ext-install -j$(nproc) pdo pdo_pgsql \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

RUN printf "<Directory ${APACHE_DOCUMENT_ROOT}>\n\tOptions -Indexes +FollowSymLinks\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n" > /etc/apache2/conf-available/l3web.conf \
    && a2enconf l3web
COPY Modules/L3_Web/ /var/www/app/
RUN chown -R www-data:www-data /var/www/app
WORKDIR /var/www/app
FROM php:8.3-apache

RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev && docker-php-ext-install pdo pdo_mysql pdo_pgsql && rm -rf /var/lib/apt/lists/*
RUN a2enmod rewrite headers

COPY . /var/www/html/

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf

RUN printf '<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/portfolio.conf && a2enconf portfolio

EXPOSE 80

# Initialize the PostgreSQL schema at runtime, not during build.
CMD ["sh", "-c", "if [ -n \"$DATABASE_URL\" ]; then php /var/www/html/tools/init-postgres.php || exit 1; fi; exec apache2-foreground"]

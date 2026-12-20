FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends libfreetype6-dev libjpeg62-turbo-dev libpng-dev libzip-dev libonig-dev libxml2-dev libcurl4-openssl-dev libicu-dev default-mysql-client apache2-utils ca-certificates unzip && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install -j2 pdo_mysql gd zip mbstring bcmath intl soap ftp exif pcntl && a2enmod rewrite headers && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY project/project/ /app/
COPY project/SQL/install.sql /opt/linksoft/install.sql
COPY railway/apache.conf /etc/apache2/sites-available/000-default.conf
COPY railway/start.sh /usr/local/bin/linksoft-start
COPY railway/demo-setup.sh /usr/local/bin/linksoft-demo-setup
COPY railway/staging-db-check.sh /usr/local/bin/linksoft-staging-db-check
COPY railway/staging-volume.sh /usr/local/bin/linksoft-staging-volume
COPY railway/staging-migrations.txt /opt/linksoft/staging-migrations.txt
COPY railway/campaign-worker.sh /usr/local/bin/linksoft-campaign-worker
RUN chmod +x /usr/local/bin/linksoft-start /usr/local/bin/linksoft-campaign-worker && rm -rf /app/storage/framework/cache/data /app/storage/framework/cache/facade-*.php /app/storage/framework/cache/laravel-excel /app/storage/framework/sessions/* /app/storage/framework/views/*.php /app/storage/logs/* /app/storage/main-cedar-391910-cd7c5ebfdd8b.json && rm -f /app/.env /app/firebase-service.json /app/main-cedar-391910-cd7c5ebfdd8b.json /app/assets/main-cedar-391910-cd7c5ebfdd8b.json /app/bootstrap/cache/config.php /app/bootstrap/cache/routes*.php && mkdir -p /app/storage/framework/{cache,sessions,views} /app/storage/logs /app/bootstrap/cache /var/www/linksoft-public && mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views && cp -a /app/assets/upload /opt/linksoft/upload-seed && ln -s /app/assets /var/www/linksoft-public/assets && ln -s /app/firebase-messaging-sw.js /var/www/linksoft-public/firebase-messaging-sw.js && printf '%s\n' '<?php require "/app/index.php";' > /var/www/linksoft-public/index.php && printf 'ok\n' > /var/www/linksoft-public/healthz && chown -R www-data:www-data /app/storage /app/bootstrap/cache /app/assets/upload && composer check-platform-reqs --no-dev
ENV PORT=8080
EXPOSE 8080
CMD ["/usr/local/bin/linksoft-start"]

FROM php:8.6.0-apache-trixie AS dev

ARG ENV=production
ARG COMPOSER_VERSION=2.11.4
ARG XDEBUG_VERSION=3.4.3

ENV ENV=$ENV
ENV COMPOSER_ALLOW_SUPERUSER=1

LABEL org.opencontainers.image.vendor="Fizk"
LABEL org.opencontainers.image.title="Kling&Bang"

WORKDIR /app

RUN apt-get update; \
     apt-get upgrade; \
     apt-get install \
        git \
        libzip-dev \
        libicu-dev \
        libpq-dev \
        libonig-dev \
        zip -y; \
        rm -rf /var/lib/apt/lists/*;


RUN echo "[PHP]\n\
memory_limit = 2048M \n\
upload_max_filesize = 512M \n\
expose_php = Off \n\n\
date.timezone = Atlantic/Reykjavik \n" >> /usr/local/etc/php/conf.d/php.ini;

RUN if [ "$ENV" != "production" ] ; then \
     pecl install xdebug-$XDEBUG_VERSION; \
     docker-php-ext-enable xdebug; \
     echo "error_reporting = E_ALL\n\
 display_startup_errors = On\n\
 display_errors = On\n\
 xdebug.mode = debug\n\
 xdebug.start_with_request=yes\n\
 xdebug.client_host=host.docker.internal\n\
 xdebug.client_port=9003\n\
 xdebug.idekey=myKey\n\
 xdebug.remote_handler=dbgp" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini; \
 fi ;

RUN if [ "$ENV" = "production" ] ; then \
    echo "opcache.enable=1\n\
opcache.jit_buffer_size=100M\n\
opcache.jit=1255\n" >> /usr/local/etc/php/conf.d/php.ini; \
    fi ;

RUN echo "<VirtualHost *:80> \n\
     ServerAdmin webmaster@localhost \n\
     DocumentRoot /app/www \n\
     # ErrorLog \${APACHE_LOG_DIR}/error.log \n\
     ErrorLog /dev/null \n\
     # CustomLog \${APACHE_LOG_DIR}/access.log combined \n\
     CustomLog /dev/null combined \n \
     <Directory /app/www/> \n\
         Options Indexes FollowSymLinks \n\
         AllowOverride None \n\
         Require all granted \n\n\
         \
         RewriteEngine on \n\
         RewriteCond %{REQUEST_FILENAME} !-d \n\
         RewriteCond %{REQUEST_FILENAME} !-f \n\
         RewriteRule . index.php [L] \n\
     </Directory> \n\
 </VirtualHost>" > /etc/apache2/sites-available/000-default.conf;

RUN a2enmod rewrite;

RUN docker-php-ext-install pdo pdo_pgsql; \
    docker-php-ext-configure opcache --enable-opcache; \
    docker-php-ext-install opcache; \
    docker-php-ext-install zip; \
    docker-php-ext-configure intl; \
    docker-php-ext-install intl; \
    docker-php-ext-install mbstring; \
    docker-php-ext-install sockets; \
    apt-get update && apt-get install -y --no-install-recommends libmagickwand-dev; \
    mkdir -p /usr/src/php/ext/imagick; \
    curl -fsSL https://github.com/Imagick/imagick/archive/refs/heads/master.tar.gz | tar xvz -C /usr/src/php/ext/imagick --strip 1; \
    docker-php-ext-install imagick; \
    rm -rf /var/lib/apt/lists/* /usr/src/php/ext/imagick;

RUN curl -sS https://getcomposer.org/installer \
    | php -- --install-dir=/usr/local/bin --filename=composer --version=$COMPOSER_VERSION

COPY ./composer.json ./composer.json
COPY ./composer.lock ./composer.lock

RUN if [ "$ENV" != "production" ] ; then \
    composer install --no-interaction --no-cache; \
    composer dump-autoload; \
fi ;

RUN if [ "$ENV" = "production" ] ; then \
    composer install --no-interaction --no-dev --no-cache -o; \
    composer dump-autoload -o; \
fi ;

RUN if [ "$ENV" = "production" ] ; then \
    mkdir /app/.cache; \
    chown www-data /app/.cache; \
fi ;

USER www-data

COPY --chown=www-data:www-data bin bin
COPY --chown=www-data:www-data config config
COPY --chown=www-data:www-data schema schema
COPY --chown=www-data:www-data src src
COPY --chown=www-data:www-data www www
COPY --chown=www-data:www-data templates templates

CMD ["bash", "-c", "composer db-migrate -- $(pwd)/schema; apache2-foreground"]

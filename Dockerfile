FROM php:8.2-apache-bullseye

# Instalar pdo_mysql y habilitar mod_rewrite
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite


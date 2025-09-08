# Usar PHP con Apache
FROM php:8.2-apache

# Copiar los archivos de la web al contenedor
COPY ./www /var/www/html/

# Habilitar mod_rewrite si lo necesitas
RUN a2enmod rewrite

# Instalar extensiones de MySQL para PHP
RUN docker-php-ext-install mysqli pdo pdo_mysql

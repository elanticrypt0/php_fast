FROM php:8.3-apache

# Actualizar repositorios e instalar dependencias básicas
RUN apt-get update && apt-get install -y \
    git \
    zip \
    unzip \
    libzip-dev

# Instalar extensiones de PHP necesarias
# pdo_mysql es vital para conectar con MySQL
RUN docker-php-ext-install pdo pdo_mysql zip

# Habilitar mod_rewrite de Apache (Requerido por Flight PHP)
RUN a2enmod rewrite

# Configurar Apache para permitir archivos .htaccess
# Esto modifica la configuración predeterminada para cambiar AllowOverride None a All
ENV APACHE_DOCUMENT_ROOT /var/www/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}/!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Instalar Composer globalmente (opcional, pero útil para instalar Flight)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY ./www/composer.json ./www/composer.lock ./

RUN composer install --no-scripts --no-autoloader

COPY ./www .

RUN composer dump-autoload --optimize
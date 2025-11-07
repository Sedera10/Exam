FROM php:8.2-apache

# Installation des dépendances et extensions MySQL
RUN apt-get update && apt-get install -y iputils-ping \
    libzip-dev zip unzip libpng-dev libonig-dev libxml2-dev nano \
    && docker-php-ext-install pdo pdo_mysql mysqli
    

RUN apt-get update && apt-get install -y sudo\
    docker.io \
    && rm -rf /var/lib/apt/lists/

# Installer le client MySQL
RUN apt-get update && apt-get install -y default-mysql-client && rm -rf /var/lib/apt/lists/*
# Active mod_rewrite pour Apache (utile pour les frameworks web)
RUN a2enmod rewrite

# RUN groupadd -g 984 docker \
#     && usermod -aG docker www-data

RUN groupadd -f docker && usermod -aG docker www-data

# Copier le VirtualHost personnalisé directement
COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf

# Copier le .htaccess
COPY apache/.htaccess /var/www/html/.htaccess

ENV MYSQL_ALLOW_EMPTY_PASSWORD=yes

# Copie ton code source
COPY . /var/www/html/

# Donne les droits à Apache
RUN chown -R www-data:www-data /var/www/html

# Exposition du port
EXPOSE 80

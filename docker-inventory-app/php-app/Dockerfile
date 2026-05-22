# ============================================================ 
# Dockerfile — PHP 8.2 + Apache Application Server 
# ============================================================ 
  
FROM php:8.2-apache 
  
# Install the mysqli and pdo_mysql extensions so PHP can 
# connect to the MySQL 8 container 
RUN docker-php-ext-install mysqli pdo pdo_mysql && \ 
    docker-php-ext-enable  mysqli pdo pdo_mysql 
  
# Enable mod_rewrite for clean URL support 
RUN a2enmod rewrite 
  
# Set the Apache document root to /var/www/html (default). 
# All PHP source files will be copied here. 
WORKDIR /var/www/html 
  
# Copy the entire PHP application source into the image 
COPY src/ . 
  
# Expose port 80 (Apache default) 
EXPOSE 80
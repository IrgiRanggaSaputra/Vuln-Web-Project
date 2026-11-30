FROM php:8.2-apache

# Buat direktori data database dan repositori uploads
RUN mkdir -p /var/www/data /var/www/html/uploads

# Salin source code aplikasi ke web root Apache
COPY app/ /var/www/html/

# Atur kepemilikan dan hak akses berkas agar dapat ditulis oleh Apache (www-data)
RUN chown -R www-data:www-data /var/www/data /var/www/html && \
    chmod -R 777 /var/www/data /var/www/html/uploads

EXPOSE 80

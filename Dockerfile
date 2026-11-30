FROM php:8.2-apache

RUN mkdir -p /var/www/data /var/www/html/uploads

COPY app/ /var/www/html/
COPY entrypoint.sh /usr/local/bin/entrypoint.sh

# Pastikan permission eksekusi dan bersihkan CRLF windows
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && \
    chmod +x /usr/local/bin/entrypoint.sh && \
    chown -R www-data:www-data /var/www/data /var/www/html && \
    chmod -R 777 /var/www/data /var/www/html/uploads

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]

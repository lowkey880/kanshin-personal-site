# Personal website (PHP 8.3 + Apache). No database, no build step.
# Render sets $PORT; locally the container listens on 80.
FROM php:8.3-apache

# mod_rewrite (HTTPS redirect, folder denies), mod_headers (security headers), mod_expires (caching);
# let the site's .htaccess files apply; hide Apache/PHP version banners.
RUN a2enmod rewrite headers expires \
 && sed -ri 's!AllowOverride None!AllowOverride All!g' /etc/apache2/apache2.conf \
 && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/zz-hardening.conf \
 && a2enconf zz-hardening \
 && printf 'expose_php = Off\ndisplay_errors = Off\nlog_errors = On\n' > /usr/local/etc/php/conf.d/zz-prod.ini

COPY htdocs/ /var/www/html/
RUN rm -f /var/www/html/config.php /var/www/html/config.example.php \
 && chown -R www-data:www-data /var/www/html

ENV PORT=80 \
    APP_ENV=production \
    SITE_URL=""

# Listen on $PORT (Render) instead of the fixed 80, then start Apache in the foreground.
CMD ["sh", "-c", "sed -ri \"s/^Listen [0-9]+/Listen ${PORT:-80}/\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT:-80}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]

# Progress Business - company profile CMS (native PHP) on PHP 8.3 + Apache.
FROM php:8.3-apache-bookworm

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends wget; \
    rm -rf /var/lib/apt/lists/*; \
    docker-php-ext-install mysqli; \
    a2dismod -f autoindex status; \
    a2dissite 000-default; \
    : > /etc/apache2/ports.conf

ENV APACHE_RUN_DIR=/tmp/apache2/run \
    APACHE_PID_FILE=/tmp/apache2/run/apache2.pid \
    APACHE_LOCK_DIR=/tmp/apache2/lock \
    BASE_PATH="" \
    APP_URL=""

COPY docker/apache.conf /etc/apache2/sites-enabled/progress-business.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-progress-business.ini

# Application code (owned by root, read-only for the web user).
COPY --chown=root:root . /var/www/html/
RUN set -eux; \
    mkdir -p /opt/app/uploads; \
    mv /var/www/html/news_images /var/www/html/photo_member /opt/app/uploads/; \
    ln -s /tmp/uploads/news_images /var/www/html/news_images; \
    ln -s /tmp/uploads/photo_member /var/www/html/photo_member; \
    mv /var/www/html/progressbusiness_db.sql /opt/app/seed.sql; \
    mv /var/www/html/docker/db.php /var/www/html/docker/reset-uploads.sh /var/www/html/docker/entrypoint.sh /opt/app/; \
    mv /var/www/html/docker/demo-reset /usr/local/bin/demo-reset; \
    rm -rf /var/www/html/docker /var/www/html/Dockerfile /var/www/html/README.md; \
    echo ok > /var/www/healthz.txt; \
    chmod -R a+rX /var/www /opt/app; \
    chmod 755 /opt/app/*.sh /usr/local/bin/demo-reset

USER www-data
EXPOSE 8080
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s CMD wget -q --spider http://127.0.0.1:8080/healthz || exit 1
ENTRYPOINT ["/opt/app/entrypoint.sh"]
CMD ["apache2-foreground"]

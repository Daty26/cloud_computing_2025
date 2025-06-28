FROM opensuse/leap:latest

RUN zypper --non-interactive refresh && \
    zypper --non-interactive install --no-confirm apache2 apache2-mod_php8 php8 php8-pgsql php8-mbstring composer && \
    zypper clean

WORKDIR /srv/www/htdocs

#COPY public/ /srv/www/htdocs/
#COPY src/ /srv/www/htdocs/src/
#COPY templates/ /srv/www/htdocs/templates/
#COPY vendor/ /srv/www/htdocs/vendor/
#COPY config/ /srv/www/htdocs/config/

COPY ./ /srv/www/htdocs/

#RUN composer install

RUN chown -R wwwrun:www /srv/www/htdocs
RUN echo "ServerName localhost" >> /etc/apache2/httpd.conf
#RUN sed -i 's/^DirectoryIndex.*/DirectoryIndex index.php index.html/' /etc/apache2/httpd.conf


RUN echo "LoadModule php_module /usr/lib64/apache2/mod_php8.so" > /etc/apache2/conf.d/php8.conf && \
    echo "<IfModule php_module>" >> /etc/apache2/conf.d/php8.conf && \
    echo "  AddHandler application/x-httpd-php .php" >> /etc/apache2/conf.d/php8.conf && \
    echo "  AddType application/x-httpd-php .php" >> /etc/apache2/conf.d/php8.conf && \
    echo "  DirectoryIndex index.php" >> /etc/apache2/conf.d/php8.conf && \
    echo "</IfModule>" >> /etc/apache2/conf.d/php8.conf
#add in /etc/apache2/default-server.conf to Options [Indexes FollowSymLinks]
EXPOSE 80

RUN composer install --no-dev --optimize-autoloader

CMD ["/usr/sbin/httpd", "-D", "FOREGROUND"]


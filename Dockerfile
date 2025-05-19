FROM opensuse/leap:latest

RUN zypper refresh && \
    zypper install -y apache2 apache2-mod_php8 php8 php8-pgsql && \
    zypper clean

COPY public/ /srv/www/htdocs/
COPY src/ /srv/www/htdocs/src/
COPY templates/ /srv/www/htdocs/templates/
COPY vendor/ /srv/www/htdocs/vendor/
COPY config/ /srv/www/htdocs/config/

RUN chown -R wwwrun:www /srv/www/htdocs/

EXPOSE 8095

CMD ["/usr/sbin/httpd", "-D", "FOREGROUND"]


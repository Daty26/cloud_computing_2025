FROM opensuse/leap:latest

RUN zypper --non-interactive refresh && \
    zypper --non-interactive install --no-confirm postgresql-server postgresql && \
    zypper clean

RUN mkdir -p /var/lib/pgsql/data && \
    chown -R postgres:postgres /var/lib/pgsql && \
    chmod -R 700 /var/lib/pgsql
RUN mkdir -p /run/postgresql && \
    chown postgres:postgres /run/postgresql && \
    chmod 775 /run/postgresql
USER postgres
RUN initdb /var/lib/pgsql/data


EXPOSE 5432

USER postgres
CMD ["/usr/bin/postgres", "-D", "/var/lib/pgsql/data"]
FROM opensuse/leap:latest

RUN zypper --non-interactive refresh && \
    zypper --non-interactive install --no-confirm postgresql-server postgresql vim && \
    zypper clean

RUN mkdir -p /var/lib/pgsql/data && \
    chown -R postgres:postgres /var/lib/pgsql && \
    chmod -R 700 /var/lib/pgsql
RUN mkdir -p /run/postgresql && \
    chown postgres:postgres /run/postgresql && \
    chmod 775 /run/postgresql
USER postgres
RUN initdb /var/lib/pgsql/data

RUN echo "ALTER USER postgres WITH PASSWORD '1234';" > /tmp/set-pw.sql && \
    /usr/bin/postgres -D /var/lib/pgsql/data & \
    sleep 5 && \
    psql -U postgres -f /tmp/set-pw.sql && \
    pkill postgres

RUN echo "listen_addresses = '*'" >> /var/lib/pgsql/data/postgresql.conf && \
    echo "host all all 0.0.0.0/0 md5" >> /var/lib/pgsql/data/pg_hba.conf


EXPOSE 5432

USER postgres
CMD ["/usr/bin/postgres", "-D", "/var/lib/pgsql/data"]
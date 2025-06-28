FROM opensuse/leap:latest

RUN zypper --non-interactive refresh && \
    zypper --non-interactive install --no-confirm postgresql-server postgresql&& \
    zypper clean

RUN mkdir -p /var/lib/pgsql/data /run/postgresql && \
    chown -R postgres:postgres /var/lib/pgsql /run/postgresql && \
    chmod 700 /var/lib/pgsql/data && \
    chmod 775 /run/postgresql

USER postgres
RUN initdb -D /var/lib/pgsql/data

RUN echo "listen_addresses = '*'" >> /var/lib/pgsql/data/postgresql.conf && \
    echo "host all all 0.0.0.0/0 md5" >> /var/lib/pgsql/data/pg_hba.conf

COPY db/init.sql /tmp/init.sql
RUN echo "ALTER USER postgres WITH PASSWORD '1234';" > /tmp/set-pw.sql && \
    /usr/bin/postgres -D /var/lib/pgsql/data & \
    sleep 5 && \
    psql -U postgres -f /tmp/set-pw.sql && \
    psql -U postgres -f /tmp/init.sql && \
    pkill postgres

EXPOSE 5432

CMD ["/usr/bin/postgres", "-D", "/var/lib/pgsql/data"]

FROM opensuse/leap:latest

# Install PostgreSQL and vim
RUN zypper --non-interactive refresh && \
    zypper --non-interactive install --no-confirm postgresql-server postgresql vim && \
    zypper clean

# Prepare required directories with correct permissions
RUN mkdir -p /var/lib/pgsql/data /run/postgresql && \
    chown -R postgres:postgres /var/lib/pgsql /run/postgresql && \
    chmod 700 /var/lib/pgsql/data && \
    chmod 775 /run/postgresql

# Switch to postgres user and initialize database
USER postgres
RUN initdb -D /var/lib/pgsql/data

# Configure PostgreSQL to allow external connections
RUN echo "listen_addresses = '*'" >> /var/lib/pgsql/data/postgresql.conf && \
    echo "host all all 0.0.0.0/0 md5" >> /var/lib/pgsql/data/pg_hba.conf

# Set default postgres user password and run init SQL
COPY init.sql /tmp/init.sql
RUN echo "ALTER USER postgres WITH PASSWORD '1234';" > /tmp/set-pw.sql && \
    /usr/bin/postgres -D /var/lib/pgsql/data & \
    sleep 5 && \
    psql -U postgres -f /tmp/set-pw.sql && \
    psql -U postgres -f /tmp/init.sql && \
    pkill postgres

EXPOSE 5432

CMD ["/usr/bin/postgres", "-D", "/var/lib/pgsql/data"]

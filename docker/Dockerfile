FROM docker.io/library/php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        curl \
        libzip-dev \
        libpng-dev \
        libonig-dev \
        libxml2-dev \
        libaio1t64 \
        nodejs \
        npm \
    && docker-php-ext-install pdo_mysql mysqli bcmath gd \
    && rm -rf /var/lib/apt/lists/*

COPY --from=docker.io/library/composer:2 /usr/bin/composer /usr/local/bin/composer

# Oracle Instant Client + oracledb (thick mode) — lives outside /var/www/html
# because docker-compose bind-mounts the project over that path at runtime.
RUN mkdir -p /opt/oracle && cd /opt/oracle \
    && curl -sSL -o instantclient.zip "https://download.oracle.com/otn_software/linux/instantclient/2380000/instantclient-basiclite-linux.x64-23.8.0.25.04.zip" \
    && unzip -q instantclient.zip -d /opt/oracle \
    && rm instantclient.zip

RUN mkdir -p /opt/oracle-sync && cd /opt/oracle-sync && npm install oracledb@6 --omit=dev

# libaio1t64 (Debian trixie t64 transition) ships libaio.so.1t64.* — Instant Client wants libaio.so.1
RUN ln -sf $(find /usr/lib -name 'libaio.so.1t64*' ! -type l | head -1) /usr/lib/x86_64-linux-gnu/libaio.so.1 \
    && ldconfig

ENV LD_LIBRARY_PATH=/opt/oracle/instantclient_23_8
ENV ORACLE_CLIENT_LIB_DIR=/opt/oracle/instantclient_23_8
ENV NODE_PATH=/opt/oracle-sync/node_modules

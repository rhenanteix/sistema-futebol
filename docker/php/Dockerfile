FROM php:8.3-fpm-alpine

ARG UID=1000
ARG GID=1000

# Dependências do sistema + extensões PHP
RUN apk add --no-cache git unzip libpq-dev $PHPIZE_DEPS \
    && docker-php-ext-install pdo_pgsql pcntl bcmath \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del $PHPIZE_DEPS

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Usuário com o mesmo UID do seu usuário local (evita arquivos "de root" no host)
RUN addgroup -g ${GID} dev && adduser -D -u ${UID} -G dev dev \
    && sed -i "s/user = www-data/user = dev/; s/group = www-data/group = dev/" \
       /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www
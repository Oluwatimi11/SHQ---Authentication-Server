FROM ubuntu:16.04

# ------ The following section is required to build up our nginx, php and composer infrastructure ------
RUN apt-get update -y
RUN apt-get install --no-install-recommends -y \
    python \
    tzdata \
    build-essential \
    ca-certificates \
    curl \
    wget \
    git \
    openssh-client \
    php-cli \
    php-json \
    php-fpm \
    php-intl \
    php-curl \
    php-mysql \
    php-gd \
    php-redis \
    php-mbstring \
    php-zip \
    php-dom \
    nginx

ENV DEBIAN_FRONTEND noninteractive
RUN echo "Europe/Paris" > /etc/timezone; dpkg-reconfigure tzdata

# Allow shell for www-data (to make composer commands)
RUN sed -i -e 's/\/var\/www:\/usr\/sbin\/nologin/\/var\/www:\/bin\/bash/' /etc/passwd

# UMASK par defaut
RUN sed -i -e 's/^UMASK *[0-9]*.*/UMASK    002/' /etc/login.defs

# CONF PHP-FPM
RUN sed -i "s/^;catch_workers_output = yes$/catch_workers_output = yes/" /etc/php/7.0/fpm/pool.d/www.conf && \
    sed -i "s/^;clear_env = no$/clear_env = no/" /etc/php/7.0/fpm/pool.d/www.conf

RUN sed -i "s/display_errors = .*/display_errors = stderr/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/memory_limit = .*/memory_limit = 2048M/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/;date.timezone.*/date.timezone = Europe\/Paris/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/max_execution_time = .*/max_execution_time = 300/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/max_input_time = .*/max_input_time = 300/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/post_max_size = .*/post_max_size = 32M/" /etc/php/7.0/fpm/php.ini && \
    sed -i "s/upload_max_filesize = .*/upload_max_filesize = 32M/" /etc/php/7.0/fpm/php.ini

RUN apt-get install --reinstall apt-transport-https

#install New Relic's PHP agent
RUN echo 'deb http://apt.newrelic.com/debian/ newrelic non-free' | tee /etc/apt/sources.list.d/newrelic.list && \
    wget -O- https://download.newrelic.com/548C16BF.gpg | apt-key add - && apt-get update && \
    apt-get install -y newrelic-php5 && \
    newrelic-install install

# CONF PHP-CLI
RUN sed -i "s/;date.timezone.*/date.timezone = Europe\/Paris/" /etc/php/7.0/cli/php.ini

RUN mkdir -p /run/php

RUN curl -s https://packagecloud.io/install/repositories/phalcon/stable/script.deb.sh | bash
RUN apt-get install php7.0-phalcon

# CONF Nginx
ADD docker/vhost.conf /etc/nginx/sites-enabled/default

# SSL
RUN mkdir -p /etc/nginx/ssl

ADD docker/nginx.crt /etc/nginx/ssl
ADD docker/nginx.key /etc/nginx/ssl

# ------ From here on we do specifics for our code. The above commands were just to build up our container. ------

# Install vim for dev use
RUN apt-get install vim -y

# create the log directory
RUN mkdir -p /var/log/applications/oauth

# This particular image works in the /var/www folder (which is where nginx points to)
# Code is copied from the host machine to this folder in the container as a last step.
WORKDIR /var/www
COPY . /var/www

# Make "runtime" directory for use by web-app. We set writable nature explicitly.
RUN mkdir -p /var/www/protected/runtime

# And give ownership to the protected folder.
RUN chown -R www-data.www-data protected
RUN chown -R www-data.www-data /var/log/applications/oauth

# Composer
RUN curl -sS https://getcomposer.org/installer | php || (echo "Failed to download composer installer" && exit 1)

RUN mv composer.phar /usr/local/bin/composer

# Composer Install PHP libraries
RUN composer install

EXPOSE 80
EXPOSE 443

# Map a volume for the log files and add a volume to override the code
#VOLUME ["/var/www", "/var/log/applications/oauth"]

# Finally, after all of this, ensure our image automatically seeks out and populates env vars and linked vars
# and starts up relevant nginx and php processes. We have a single script that does this for us, contained in our
# source code copied across earlier.
CMD ["bash", "/var/www/docker/start.sh"]

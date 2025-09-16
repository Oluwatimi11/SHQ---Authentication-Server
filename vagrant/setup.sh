#!/bin/bash

SERVICE="OAUTH Service"
PHALCON="v2.0.6"
MYSQL_DB="auth_db"
MYSQL_USER="auth"
MYSQL_PASS="auth"

echo "Provisioning Konga SOA Development Environment for: $SERVICE"

echo "Installing Phalcon"
echo "Cloning Phalcon Repository"
cd /usr/local/src
git clone https://github.com/phalcon/cphalcon.git
cd cphalcon
echo "Checking out tag $PHALCON"
git checkout phalcon-$PHALCON
echo "Building and installing Phalcon"
cd build
./install
echo "extension=phalcon.so" > /etc/php5/mods-available/phalcon.ini
ln -s /etc/php5/mods-available/phalcon.ini /etc/php5/cli/conf.d/20-phalcon.ini
ln -s /etc/php5/mods-available/phalcon.ini /etc/php5/fpm/conf.d/20-phalcon.ini

echo "Installing Composer"
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

echo "Installing Codeception"
wget -O /usr/local/bin/codecept http://codeception.com/codecept.phar
chmod a+rx /usr/local/bin/codecept

echo "Configuring Nginx"
cp /vagrant/vagrant/config/nginx_vhost /etc/nginx/sites-available/nginx_vhost > /dev/null
ln -s /etc/nginx/sites-available/nginx_vhost /etc/nginx/sites-enabled/
rm -rf /etc/nginx/sites-available/default
service nginx restart > /dev/null
service php5-fpm restart > /dev/null

echo "Configuring MySQL"
echo "Droping database $DB if it already exists."
mysql -e "DROP DATABASE IF EXISTS $MYSQL_DB;"
mysql -e "CREATE DATABASE $MYSQL_DB;"
mysql -e "GRANT ALL PRIVILEGES ON $MYSQL_DB.* TO $MYSQL_USER@'localhost' IDENTIFIED BY '$MYSQL_PASS';"
mysql $MYSQL_DB < /vagrant/data/authdb.sql

echo "Installing Composer Dependencies"
cd /vagrant
composer update

echo "Updating hosts file"
echo "127.0.0.1  local.auth.konga.com" >> /etc/hosts

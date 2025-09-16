#!/bin/bash

# Call "preparation" steps - sorts out our env vars for docker linking.
. docker/prep.sh

# Now start our various services...
# Start php-fpm
service php7.0-fpm restart

# Start nginx in foreground. This will keep the docker image open.
nginx -g 'daemon off;'

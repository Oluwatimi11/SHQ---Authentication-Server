Authentication Server
===================================
Authentication server for Konga APIs, part of the SOA.

[![Build Status](http://ci.konga.com/buildStatus/icon?job=AuthenticationServer)](http://ci.konga.com/job/AuthenticationServer/)


# Using Vagrant
1. Install [VirtualBox](https://www.virtualbox.org/)
2. Install [Vagrant](tps://www.vagrantup.com)

From the root of your cloned git repo:

```
#!cli
vagrant up
```

To SSH to the VM:

```
#!cli
vagrant ssh
```

For help:

```
#!cli
vagrant -h
```

All of the VM configuration resides in **Vagrantfile** and the provisioning resides in **vagrant/setup.sh**

# Using Docker
## OAuth Service
This is a middleware/service that provides access to the OAuth API

## Starting the program
From the root of the project, type in the following command `./bin/start_disposable.sh`

## Running application
Before running the application, you have to start a couple of service. Below are the commands to run:
`service nginx restart`
`service php5-fpm restart`

These commands should be run inside the docker container. Ideally where you have `root@18d322fa5c11:/var/www#` 
for instance.

## Accessing service from POSTMAN or browser
In other to see the IP of your docker machine, run `docker-machine ip default` and you should see an ip like
`192.168.99.100`. Run `docker ps` under the PORTS column, copy the first port number after `0.0.0.0`, you should have
something like `32773`, open your browser and enter both the address and port number `192.168.99.100:32773`.


## Running Migration
Connect to the mysql container using SQL Pro or workbench and import the file in /data

## Project Documentation
https://kongaonline.atlassian.net/wiki/display/IT/API+Authentication+Using+Oauth2
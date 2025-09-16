<?php

/**
 * @author Adegoke Obasa <adegoke.obasa@konga.com>
 */

return new \Phalcon\Config(array(
    'database' => array(
        'adapter'    => 'Mysql',
        'host'       => getenv('DB_HOST'),
        'username'   => getenv('DB_USERNAME'),
        'password'   => getenv('DB_PASSWORD'),
        'dbname'     => getenv('DB_NAME'),
    ),

    'application' => array(
        'modelsDir'        => APP_DIR . DS . 'models',
        'controllersDir'   => APP_DIR . DS . 'controllers',
        'controllersV2Dir' => APP_DIR . DS . 'controllers' . DS . 'V2',
        'libsDir'          => APP_DIR . DS . 'libs',
        'baseUri'          => '/',
    )
));

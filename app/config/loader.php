<?php
/**
 * @author Adegoke Obasa <adegoke.obasa@konga.com>
 */

/**
 * Registering an autoloader
 */
$loader = new \Phalcon\Loader();

$loader->registerDirs(
    array(
        $config->application->modelsDir,
        $config->application->controllersDir,
        $config->application->libsDir,
    )
);

$loader->registerNamespaces(
    array(
        'Auth\Controller\V2' => $config->application->controllersV2Dir,
    )
);

$loader->register();

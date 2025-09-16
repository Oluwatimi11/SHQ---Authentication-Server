<?php
use Phalcon\Mvc\Micro\Collection as MicroCollection;

error_reporting(E_ALL);
date_default_timezone_set("UTC");

define("DS", DIRECTORY_SEPARATOR);
define("APP_DIR", dirname(__DIR__) . DS . "app");
define("NEW_RELIC_PLUGIN_NAME", "newrelic");

try {
    /**
     * Read the configuration
     */

    $env = getenv('APPLICATION_ENV');

    $config = include APP_DIR . DS . "config" . DS . "config.php";

    /**
     * Read auto-loader
     */
    include APP_DIR . DS . "config" . DS . "loader.php";

    /**
     * Read services
     */
    include APP_DIR . DS . "config" . DS . "services.php";


    /**
     * Create Application
     */
    $app = new \Phalcon\Mvc\Micro($di);

    /**
     * Setup NewRelic Logging with proper transaction name
     * https://docs.newrelic.com/docs/agents/php-agent/frameworks-libraries/php-frameworks-integrating-support-new-relic
     *
     */
    $app->before(function () use ($app) {
        if (extension_loaded(NEW_RELIC_PLUGIN_NAME)) {
            newrelic_name_transaction($app->router->getMatchedRoute()->getPattern());
            newrelic_set_appname(getenv('newrelic_appname'),getenv('newrelic_licence'));
            newrelic_background_job(false);
        }
    });

    /**
     * Add your routes here
     */

    $health = new MicroCollection();
    $health->setHandler("HealthController", true);
    $health->setPrefix('/health');
    $health->map('/', 'index');
    $app->mount($health);

    /**
     * Handles Calls to /token
     */
    $token = new MicroCollection();
    $token->setHandler("TokenController", true);
    $token->setPrefix('/token');
    $token->map('/', 'index');
    $token->get('/validate', 'validate');
    $app->mount($token);

    /**
     * Handles Calls to /authorize
     */
    $authorize = new MicroCollection();
    $authorize->setHandler("AuthorizeController", true);
    $authorize->setPrefix('/authorize');
    $authorize->get('/', 'index');
    $authorize->get('/validate', 'validate');
    $app->mount($authorize);

    /**
     * Handles Calls to v2/token
     */
    $tokenV2 = new MicroCollection();
    $tokenV2->setHandler('Auth\Controller\V2\TokenController', true);
    $tokenV2->setPrefix('/v2/token');
    $tokenV2->post('/', 'index');
    $tokenV2->get('/validate', 'validate');
    $app->mount($tokenV2);

    /**
     * Handles Calls to v2/authorize
     */
    $authorizeV2 = new MicroCollection();
    $authorizeV2->setHandler('Auth\Controller\V2\AuthorizeController', true);
    $authorizeV2->setPrefix('/v2/authorize');
    $authorizeV2->get('/', 'index');
    $authorizeV2->get('/validate', 'validate');
    $app->mount($authorizeV2);

    /**
     * Not found handler
     */
    $app->notFound(function () use ($app) {
        $app->response->setStatusCode(404, HttpStatusCodes::getMessage(404))->sendHeaders();
        $app->response->setContentType('application/json');
        $app->response->setJsonContent(
            array(
                'status'  => 'error',
                'message' => ResponseMessages::METHOD_NOT_IMPLEMENTED,
                'code'    => ResponseCodes::METHOD_NOT_IMPLEMENTED
            )
        );
        $app->response->send();
    });

    $app->handle();
} catch (\Exception $e) {
    $app->response->setStatusCode(500, HttpStatusCodes::getMessage(500))->sendHeaders();

    echo json_encode(array(
        'status'  => 'error',
        'message' => ResponseMessages::INTERNAL_SERVER_ERROR,
        'code'    => ResponseCodes::INTERNAL_SERVER_ERROR,
        'ex'      => $e->getMessage()
    ));
};

<?php
/**
 * Created by PhpStorm.
 * User: Adegoke Obasa <adegoke.obasa@konga.com>
 * Date: 7/16/14
 * Time: 9:51 AM
 */

class OAuthController extends \Phalcon\Mvc\Controller
{

    public $server;

    public function onConstruct()
    {
        require APP_DIR . DS . "libs" . DS . "OAuth2" . DS . "Autoloader.php";

        OAuth2\Autoloader::register();

        // $dsn is the Data Source Name for your database, for exmaple "mysql:dbname=my_oauth2_db;host=localhost"
        $config = $this->getDI()->get('config');
        $host = $config->database->host;
        $db = $config->database->dbname;
        $storage = new OAuth2\Storage\Pdo(array (
            'dsn' => "mysql:host=$host;dbname=$db",
            'username' => $config->database->username,
            'password' => $config->database->password));

        $scopeUtil = new OAuth2\Scope($storage);

        // Pass a storage object or array of storage objects to the OAuth2 server class
        $this->server = new OAuth2\Server($storage);

        $this->server->setConfig('enforce_state', false);

        // Add the "Client Credentials" grant type (it is the simplest of the grant types)
        $this->server->addGrantType(new OAuth2\GrantType\ClientCredentials($storage));

        // Add the "Authorization Code" grant type (this is where the oauth magic happens)
        $this->server->addGrantType(new OAuth2\GrantType\AuthorizationCode($storage));

        // Refresh Token Grant Type
        $this->server->addGrantType(new OAuth2\GrantType\RefreshToken($storage));

        $this->server->setScopeUtil($scopeUtil);
    }

    /**
     * Send JSON response
     */
    protected function sendResponse()
    {
        $this->response->setContentType('application/json');
        $this->response->send();
    }

    /**
     * Send response code without content
     *
     * @param $code
     * @param $message
     */
    protected function sendResponseCode($code, $message)
    {
        $this->response->setStatusCode($code, $message);
        $this->response->send();
    }

    /**
     * Set HTTP Status code, return error status, error code, error message
     *
     * @param $message
     * @param $error_code
     * @param int $http_status_code
     * @param null $data
     */
    public function sendError($message, $error_code, $http_status_code=500, $data=NULL)
    {
        $response = array(
            'status'  => 'error',
            'message' => $message,
            'code'    => $error_code
        );

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        $this->response->setStatusCode($http_status_code, HttpStatusCodes::getMessage($http_status_code))->sendHeaders();
        $this->response->setJsonContent($response);
        $this->response->send();
    }

}

<?php
/**
 * @class OAuthController
 * @author Deen Hans <deen.hans@konga.com>
 */
namespace Auth\Controller\V2;

use \Phalcon\Mvc\Controller;
use \OAuth2\GrantType\UserCredentials;
use \OAuth2\GrantType\AuthorizationCode;
use \OAuth2\GrantType\RefreshToken;
use \OAuth2\Autoloader;
use \OAuth2\Server;
use \OAuth2\Storage\Pdo;
use \OAuth2\Scope;
use \ResponseCodes;
use \HttpStatusCodes;

class OAuthController extends Controller
{
    protected $server;
    private $storage;

    /**
     * Constructor initializes OAuth2 dependencies
     */
    public function onConstruct()
    {
        Autoloader::register();

        $this->loadStorage();
        $this->server = new Server(
            $this->storage,
            $this->loadAuthConfig(),
            $this->loadGrantTypes()
        );

        $this->loadScopeUtil();
    }

    /**
     * DB connection initialize
     */
    private function loadStorage()
    {
        $config = $this->getDI()->get('config');
        $host = $config->database->host;
        $db = $config->database->dbname;

        $this->storage = new Pdo(array(
            'dsn' => sprintf('mysql:host=%s;dbname=%s', $host, $db),
            'username' => $config->database->username,
            'password' => $config->database->password
        ));
    }

    /**
     * Sets configuration for OAuth2 server
     * @return array
     */
    private function loadAuthConfig()
    {
        $authConfig = array('enforce_state' => false);
        return $authConfig;
    }

    /**
     * Sets the supported grant types
     * @return array
     */
    private function loadGrantTypes()
    {
        $grantTypes = array(
            'authorization_code' => new AuthorizationCode($this->storage),
            'user_credentials' => new UserCredentials($this->storage),
            'refresh_token' => new RefreshToken($this->storage)
        );

        return $grantTypes;
    }

    /**
     * Maps the OAuth2 error to an internal error code
     * @param $error
     * @return string
     */
    protected function errorMapper($error)
    {
        $errors = array(
            'invalid_client'         => ResponseCodes::INVALID_CLIENT_CREDENTIALS,
            'invalid_request'        => ResponseCodes::INVALID_RESPONSE_TYPE,
            'invalid_scope'          => ResponseCodes::INVALID_SCOPE,
            'invalid_grant'          => ResponseCodes::INVALID_AUTHORIZATION_CODE,
            'unsupported_grant_type' => ResponseCodes::GRANT_TYPE_NOT_SUPPORTED,
        );

        return array_key_exists($error, $errors) ? $errors[$error] : ResponseCodes::BAD_REQUEST;
    }

    /**
     * Enable OAuth2 Scope utility
     */
    private function loadScopeUtil()
    {
        $scopeUtil = new Scope($this->storage);
        $this->server->setScopeUtil($scopeUtil);
    }

    /**
     * Fetches user_id based on client_id, needed to identify client internally for authorization_code grant type
     * @param $clientId
     * @return mixed
     */
    protected function getUserId($clientId)
    {
        $clientData = $this->storage->getClientDetails($clientId);

        if (!empty($clientData)) {
            return $clientData['user_id'];
        } else {
            return null;
        }
    }

    /**
     * Send a success response if an API call was successful
     * @param $data
     */
    public function sendSuccess($data)
    {
        $this->response->setHeader('Cache-Control','no-cache, no-store, must-revalidate'); // HTTP 1.1.
        $this->response->setHeader('Pragma','no-cache'); // HTTP 1.0.
        $this->response->setHeader('Expires','0'); // Proxies

        $this->response->setStatusCode(200, HttpStatusCodes::getMessage(200))->sendHeaders();
        $this->response->setContentType('application/json');
        $this->response->setJsonContent(array(
            'status' => 'success',
            'data'   => $data
        ));

        if (!$this->response->isSent()) {
            $this->response->send();
        }
    }

    /**
     * Send an error response if an API call failed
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

        $this->response->setHeader('Cache-Control','no-cache, no-store, must-revalidate'); // HTTP 1.1.
        $this->response->setHeader('Pragma','no-cache'); // HTTP 1.0.
        $this->response->setHeader('Expires','0'); // Proxies

        $this->response->setStatusCode($http_status_code, HttpStatusCodes::getMessage($http_status_code))->sendHeaders();
        $this->response->setContentType('application/json');
        $this->response->setJsonContent($response);

        if (!$this->response->isSent()) {
            $this->response->send();
        }

        // Prevent further processing once an error is returned
        exit;
    }
}
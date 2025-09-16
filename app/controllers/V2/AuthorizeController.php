<?php
/**
 * @class AuthorizeController
 * @author Deen Hans <deen.hans@konga.com>
 */

namespace Auth\Controller\V2;

use \OAuth2\Request;
use \OAuth2\Response;

class AuthorizeController extends OAuthController
{
    public function index()
    {
        $request = Request::createFromGlobals();
        $response = new Response();

        if ($this->server->validateAuthorizeRequest($request, $response)) {

            $userId = $this->getUserId($this->request->get('client_id'));
            $this->server->handleAuthorizeRequest($request, $response, true, $userId);

            parse_str($response->getHttpHeader('Location'), $header);
            $code = array_values($header)[0];

            $data = array('code' => $code);
            $this->sendSuccess($data);

        } else {
            $errorCode = $this->errorMapper($response->getParameter('error'));
            $errorMessage = $response->getParameter('error_description');

            $this->sendError($errorMessage, $errorCode, 400);
        }
    }
}
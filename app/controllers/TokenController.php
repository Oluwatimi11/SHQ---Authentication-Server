<?php
/**
 * Created by PhpStorm.
 * User: Adegoke Obasa <adegoke.obasa@konga.com>
 * Date: 7/16/14
 * Time: 8:16 AM
 */

class TokenController extends OAuthController
{

    /**
     * Displays token settings if valid access code supplied
     */
    public function index()
    {
        // Handle a request for an OAuth2.0 Access Token and send the response to the client
        $oauthResponse = $this->server->handleTokenRequest(OAuth2\Request::createFromGlobals());

        if ($oauthResponse->getStatusCode() == 200) {
            $this->response->setHeader('Cache-Control','no-cache, no-store, must-revalidate'); // HTTP 1.1.
            $this->response->setHeader('Pragma','no-cache'); // HTTP 1.0.
            $this->response->setHeader('Expires','0'); // Proxies
            $this->response->setJsonContent(
                array(
                    'status' => 'success',
                    'data' => $oauthResponse->getParameters()
                )
            );
        } else {
            $this->response->setJsonContent(
                array(
                    'status' => 'error',
                    'message' => $oauthResponse->getParameter('error_description')
                )
            );
        }

        $this->sendResponse();
    }

    /**
     * Validate token based on token value and token type supplied
     */
    public function validate()
    {
        $requestToken = $this->request->get('token');

        if ($requestToken) {
            $token = new TokenModel();
            $tokenArray = $token->findByToken($requestToken);
            $status = $token->validateToken($tokenArray);

            if ($status) {
                return $this->sendResponseCode(204, ResponseMessages::SUCCESS);
            } else {
                return $this->sendError(ResponseMessages::UNAUTHORIZED, ResponseCodes::UNAUTHORIZED, 401);
            }
        }

        $this->sendError(ResponseMessages::BAD_REQUEST, ResponseCodes::BAD_REQUEST, 400);
    }

}

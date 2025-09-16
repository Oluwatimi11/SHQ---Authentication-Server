<?php
/**
 * Created by PhpStorm.
 * User: Adegoke Obasa <adegoke.obasa@konga.com>
 * Date: 7/16/14
 * Time: 10:09 AM
 */

class AuthorizeController extends OAuthController
{

    public function index()
    {
        $request = OAuth2\Request::createFromGlobals();
        $response = new OAuth2\Response();

        // validate the authorize request
        if (!$this->server->validateAuthorizeRequest($request, $response)) {
            // Prepare JSend Response Format
            $this->response->setJsonContent(
                array(
                    'status' => 'error',
                    'message' => $response->getParameter('error_description')
                )
            );
        } else {
            $this->server->handleAuthorizeRequest($request, $response, true);

            // Get the code from response object
            $code = substr($response->getHttpHeader('Location'),
                strpos ($response->getHttpHeader('Location'), 'code=')+5, 40);

            $this->response->setHeader('Cache-Control','no-cache, no-store, must-revalidate'); // HTTP 1.1.
            $this->response->setHeader('Pragma','no-cache'); // HTTP 1.0.
            $this->response->setHeader('Expires','0'); // Proxies

            // Prepare JSend Response Format
            $this->response->setJsonContent(
                array(
                    'status' => 'success',
                    'data' => array(
                        'code' => $code
                    )
                )
            );
        }

        $this->sendResponse();
    }

}

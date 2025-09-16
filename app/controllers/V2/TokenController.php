<?php
/**
 * @class TokenController
 * @author Deen Hans <deen.hans@konga.com>
 */

namespace Auth\Controller\V2;

use \OAuth2\Request;

class TokenController extends OAuthController
{
    public function index()
    {
        die("Here");
        $tokenResponse = $this->server->handleTokenRequest(Request::createFromGlobals());

        if ($tokenResponse->getStatusCode() == 200) {
            $data = $tokenResponse->getParameters();
            unset($data['authorize']);

            $this->sendSuccess($data);
        } else {
            $error = $this->errorMapper($tokenResponse->getParameter('error'));
            $message = $tokenResponse->getParameter('error_description');

            $this->sendError($message, $error, 400);
        }
    }

    public function validate()
    {
        $userId = $this->request->get('service');
        $scope = $this->request->get('scope');
        $token = $this->request->get('access_token');

        $data = $this->server->getAccessTokenData(Request::createFromGlobals());

        if (is_array($data) && isset($data['expires']) && is_numeric($data['expires'])) {

            $scopes = !empty($data['scope']) ? explode(' ', $data['scope']) : array();

            $expiry = $data['expires'];
            $ttl = (int) $data['expires'] - time();
            $clientId = $data['client_id'];

            if (isset($userId) && (strtolower($userId) != strtolower($data['user_id']) )) {
                $this->sendError(\ResponseMessages::INCORRECT_SERVICE, \ResponseCodes::INCORRECT_SERVICE, 403);
            }

            if (isset($scope) && !in_array($scope, $scopes)) {
                $this->sendError(\ResponseMessages::INCORRECT_SCOPE, \ResponseCodes::INCORRECT_SCOPE, 403);
            }

            $responseData = array(
                'expires' => $expiry,
                'client_id' => $clientId,
                'ttl' => $ttl,
                'scopes' => $scopes
            );

            $this->sendSuccess($responseData);

        } else {
            $tokenModel = new \TokenModel();
            $foundToken = $tokenModel->findByToken($token);


            if ($foundToken) {
                $this->sendError(\ResponseMessages::TOKEN_EXPIRED, \ResponseCodes::TOKEN_EXPIRED, 403);
            } else {
                $this->sendError(\ResponseMessages::INVALID_TOKEN, \ResponseCodes::INVALID_TOKEN, 403);
            }

        }
    }
}
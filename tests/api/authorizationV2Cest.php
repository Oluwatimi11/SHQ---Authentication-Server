<?php
use \ApiTester;

class authenticationV2Cest
{
    public function  __construct()
    {
        $this->clientId = 'test';
        $this->clientSecret = 'test';
        $this->authorizationCode = '';
        $this->responseType = 'code';
        $this->grantType = 'authorization_code';
        $this->scope = 'test/public';
        $this->userId = 'testAPI';

        $this->dbData = [
            'client_id' => $this->clientId, //all you need to get an authorization_code.
            'client_secret' => $this->clientSecret, //keep it a secret.
            'redirect_uri' => '/', //never going to be used unless app flow exist that require end-user authorization.
            'grant_types' => 'client_credentials authorization_code refresh', //client_credentials grant type used if no refresh token to be provided.
            'scope' => 'test/public test/private', //this client has full access. Tokens can still be created with no scope, token will be invalid when checked against scope.
            'user_id' => 'testAPI' //can be used to indicate which service/API the token is valid for, great for validating an access_token.
        ];
    }

    public function getAuthorizationCodeInvalidClientId(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->dontSeeInDatabase('oauth_clients', [
                'client_id' => 'false_client',
            ]
        );

        $I->sendGET('v2/authorize',
            [
                'response_type' => 'code',
                'client_id' => 'false_client'
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0007']);
    }

    public function getAuthorizationCodeInvalidResponseType(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendGET('v2/authorize',
            [
                'response_type' => '',
                'client_id' => $this->clientId,
                'response_type' => 'invalid'
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0008']);
    }

    public function getAuthorizationCodeInvalidScope(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendGET('v2/authorize',
            [
                'response_type' => $this->responseType,
                'client_id' => $this->clientId,
                'scope' => 'false_scope',
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0010']);
    }

    public function getAuthorizationCodeValidClientCredentials(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendGET('v2/authorize', [
                'response_type' => 'code',
                'client_id' => $this->clientId,
                'scope' => $this->scope
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);
        $I->seeResponseContainsJson(['status' => 'success']);
        $I->seeResponseJsonMatchesJsonPath('$.data.code');

        $code = $I->grabDataFromResponseByJsonPath('$.data.code')[0];

        $I->seeInDatabase('oauth_authorization_codes', [
            'authorization_code' => $code,
            'client_id' => $this->clientId,
            'scope' => $this->scope
        ]);

        $this->authorizationCode = $code;
    }


    public function getAccessTokenInvalidCode(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendPOST('v2/token', [
                'grant_type' => $this->grantType,
                'code' => 'false_code',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0009']);

    }

    public function getAccessTokenInvalidClientId(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendPOST('v2/token', [
                'grant_type' => $this->grantType,
                'code' => $this->authorizationCode,
                'client_id' => 'false_client',
                'client_secret' => $this->clientSecret,
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0007']);
    }

    public function getAccessTokenInvalidClientSecret(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendPOST('v2/token', [
                'grant_type' => $this->grantType,
                'code' => $this->authorizationCode,
                'client_id' => $this->clientId,
                'client_secret' => 'false_secret',
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0007']);
    }

    public function getAccessTokenInvalidGrantType(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendPOST('v2/token', [
                'grant_type' => 'false_grant_type',
                'code' => $this->authorizationCode,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(400);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0011']);
    }

    public function getAccessTokenValidCredentials(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_clients', $this->dbData);

        $I->sendPOST('v2/token', [
                'grant_type' => $this->grantType,
                'code' => $this->authorizationCode,
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
            ]
        );

        $I->seeResponseIsJson();
        $I->seeResponseCodeIs(200);

        $I->seeResponseContainsJson(['status' => 'success']);

        $I->seeResponseJsonMatchesJsonPath('$.data.access_token');
        $I->seeResponseJsonMatchesJsonPath('$.data.expires_in');
        $I->seeResponseJsonMatchesJsonPath('$.data.token_type');
        $I->seeResponseJsonMatchesJsonPath('$.data.scope');
        $I->seeResponseJsonMatchesJsonPath('$.data.refresh_token');

        $access_token = $I->grabDataFromResponseByJsonPath('$.data.access_token')[0];

        $I->seeInDatabase('oauth_access_tokens', [
            'access_token' => $access_token,
            'client_id' => $this->clientId,
            'user_id' => $this->userId,
            'scope' => $this->scope
        ]);
    }
}
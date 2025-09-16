<?php
use \ApiTester;

class validationV2Cest
{
    public function __construct()
    {

    }

    public function validateTokenInvalidToken(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');
        $I->sendGET('v2/token/validate');
        $I->seeResponseCodeIs(403);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0013']);
    }

    public function validateExpiredToken(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_access_tokens', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'client_id' => 'test',
                'user_id' => 'testAPI',
                'scope' => 'test/public',
                'expires' => '2000-01-01'
            ]
        );

        $I->sendGET('v2/token/validate', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'service' => 'testAPI',
                'scope' => 'test/private'
            ]
        );

        $I->seeResponseCodeIs(403);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0016']);
    }

    public function validateTokenIncorrectScope(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_access_tokens', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'client_id' => 'test',
                'user_id' => 'testAPI',
                'scope' => 'test/public'
            ]
        );

        $I->sendGET('v2/token/validate', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'service' => 'testAPI',
                'scope' => 'test/private'
            ]
        );

        $I->seeResponseCodeIs(403);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0014']);
    }

    public function validateTokenIncorrectUserId(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_access_tokens', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'client_id' => 'test',
                'user_id' => 'otherAPI',
                'scope' => 'test/public'
            ]
        );

        $I->sendGET('v2/token/validate', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'service' => 'testAPI',
                'scope' => 'test/public'
            ]
        );

        $I->seeResponseCodeIs(403);
        $I->seeResponseContainsJson(['status' => 'error', 'code' => 'E0015']);
    }

    public function validateTokenValidData(ApiTester $I)
    {
        $I->haveHttpHeader('Content-Type', 'application/json');

        $I->haveInDatabase('oauth_access_tokens', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'client_id' => 'test',
                'user_id' => 'testAPI',
                'scope' => 'test/public'
            ]
        );

        $I->sendGET('v2/token/validate', [
                'access_token' => 'bea27687be88892685fd0e206b06ca82e95e9523',
                'service' => 'testAPI',
                'scope' => 'test/public'
            ]
        );

        $I->seeResponseCodeIs(200);

        $I->seeResponseContainsJson(['status' => 'success']);
        $I->seeResponseJsonMatchesJsonPath('$.data.expires');
        $I->seeResponseJsonMatchesJsonPath('$.data.ttl');
    }
}
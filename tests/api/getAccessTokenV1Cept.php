<?php
use \Codeception\Module\ApiHelper;

/** @var \Codeception\Scenario $scenario */
$I = new ApiTester($scenario);
$validPeriod = ApiHelper::tokenPeriod;

/*
 * Test error response when no parameters are sent for authorize
 */
$I->wantTo('Fetch access token without any client_id');
$I->haveHttpHeader('Content-Type', 'application/x-www-form-urlencoded');

$I->sendGet("authorize");
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array('status' => 'error'));

/*
 * Test error response when wrong parameters are sent for authorize
 */
$I->wantTo('Fetch access token with invalid client_id');
$I->haveHttpHeader('Content-Type', 'application/x-www-form-urlencoded');

$falseClientId = 'false_test';
$falseClientSecret = 'false_test';
$I->dontSeeInDatabase('oauth_clients', array(
    'client_id' => $falseClientId,
    'client_secret' => $falseClientSecret,
    'redirect_uri' => '/',
));
$I->sendGet("authorize", array(
    'response_type' => 'code',
    'client_id' => $falseClientId,
    'client_secret' => $falseClientSecret,
));
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array('status' => 'error'));

/*
 * Test error response when correct parameters are sent for authorize
 */
$I->wantTo('Fetch access token with valid client_id');

$clientId = 'test';
$clientSecret = 'test';
$I->haveInDatabase('oauth_clients', array(
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'redirect_uri' => '/',
));
$I->sendGet("authorize", array(
    'response_type' => 'code',
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
));
$I->seeResponseCodeIs(200);
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array('status' => 'success'));
$I->seeResponseContains('code');
$code = $I->grabDataFromResponseByJsonPath('$.data.code');
$code = $code[0];

/*
 * Test when wrong access code is sent
 */
$I->wantTo('Fetch access_token with invalid access code or client credentials');
$I->dontSeeInDatabase('oauth_clients', array(
    'client_id' => $clientId,
    'client_secret' => $falseClientSecret,
));
$I->sendPOST('token', array(
    'grant_type' => 'authorization_code',
    'code' => $code,
    'client_id' => $clientId,
    'client_secret' => $falseClientSecret,
));
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array('status' => 'error'));

/*
 * Test when correct parameters are sent for token authentication
 */
$I->wantTo('Fetch access_token with valid credentials');
$I->seeInDatabase('oauth_clients', array(
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
));
$I->sendPOST('token', array(
    'grant_type' => 'authorization_code',
    'code' => $code,
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
));
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array('status' => 'success'));
$I->seeResponseJsonMatchesJsonPath('$.data.access_token');
$I->seeResponseJsonMatchesJsonPath('$.data.authorize.access_token');
$I->seeResponseJsonMatchesJsonPath('$.data.token_type');
$I->seeResponseJsonMatchesJsonPath('$.data.authorize.token_type');
$I->seeResponseJsonMatchesJsonPath('$.data.refresh_token');
$I->seeResponseJsonMatchesJsonPath('$.data.authorize.refresh_token');
$I->seeResponseJsonMatchesJsonPath('$.data.scope');
$I->seeResponseJsonMatchesJsonPath('$.data.authorize.scope');
$I->seeResponseContainsJson(array('expires_in' => $validPeriod));
$I->seeResponseContainsJson(array('token_type' => 'Bearer'));
$refreshToken = $I->grabDataFromResponseByJsonPath('$.data.refresh_token');
$refreshToken = $refreshToken[0];

/*
 * Test using invalid refresh token to get access token
 */
$I->wantTo('Fetch access token using invalid refresh token');
$falseRefreshToken = 'falserefreshtoken123567';
$I->dontSeeInDatabase('oauth_refresh_tokens', array(
    'refresh_token' => $falseRefreshToken,
));
$I->sendPOST('token', array(
    'grant_type' => 'refresh_token',
    'refresh_token' => $falseRefreshToken,
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
));
$I->seeResponseContainsJson(array('status' => 'error'));
$I->dontSeeResponseJsonMatchesJsonPath('$.data.access_token');

/*
 * Test using valid refresh token to get access token
 */
$I->wantTo('Fetch access token using valid refresh token');
$I->seeInDatabase('oauth_refresh_tokens', array(
    'refresh_token' => $refreshToken,
));
$I->sendPOST('token', array(
    'grant_type' => 'refresh_token',
    'refresh_token' => $refreshToken,
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
));
$I->seeResponseIsJson();
$I->seeResponseContainsJson(array(
    'status' => 'success',
));
$I->seeResponseJsonMatchesJsonPath('$.data.access_token');
$I->seeResponseContainsJson(array(
    'expires_in' => $validPeriod,
    'token_type' => 'Bearer',
));

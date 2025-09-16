<?php
/**
 * @author Omoloro Oyegoke <omoloro.oyegoke@konga.com>
 */

use \Codeception\Module\ApiHelper;

/** @var \Codeception\Scenario $scenario */
$I = new ApiTester($scenario);
$clientId = 'test123';
$accessToken1 = 'testtoken123';
$accessToken2 = 'testtoken234';
$dateFormat = 'Y-m-d H:i:s';
$validPeriod = ApiHelper::tokenPeriod;

    /*
     * Validate request when no access token is sent
     */
$I->wantTo('Validate access token when no access token is sent');
$I->sendGET('token/validate');
$I->seeResponseCodeIs(400);

/*
 * Validate when wrong access token is sent
 */
$I->wantTo('Validate access token when wrong access token is sent');
$falseToken = 'accesstoken123098';
$I->dontSeeInDatabase('oauth_access_tokens', array(
    'access_token' => $falseToken,
));
$I->sendGET('token/validate', array(
    'token' => $falseToken,
));
$I->seeResponseCodeIs(401);

/*
 * Validate when expired access token is sent
 */
$I->wantTo('Validate access token when expired access token is sent');
$I->haveInDatabase('oauth_access_tokens', array(
    'access_token' => $accessToken1,
    'client_id' => $clientId,
    'created_at' => gmdate($dateFormat, time() - $validPeriod - 100),
    'expires' => gmdate($dateFormat, time() - 100),
));
$I->sendGET('token/validate', array(
    'token' => $accessToken1,
));
$I->seeResponseCodeIs(401);

/*
 * Validate when valid access token is sent
 */
$I->wantTo('Validate access token when expired access token is sent');
$I->haveInDatabase('oauth_access_tokens', array(
    'access_token' => $accessToken2,
    'client_id' => $clientId,
    'created_at' => gmdate($dateFormat, time() - $validPeriod + 100),
    'expires' => gmdate($dateFormat, time() + 100),
));
$I->sendGET('token/validate', array(
    'token' => $accessToken2,
));
$I->seeResponseCodeIs(204);
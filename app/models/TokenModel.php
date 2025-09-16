<?php
/**
 * Class TokenModel
 *
 * Model for Access to Token Model
 *
 * @author Omoloro Oyegoke<omoloro.oyegoke@konga.com>
 */
class TokenModel extends \Phalcon\Mvc\Model
{

    public function initialize()
    {
        $this->setConnectionService('dbconnection');
        $this->setSource('oauth_access_tokens');
    }

    /**
     * Find token by token value depending on the type of token
     *
     * @param $token string token
     * @return \Phalcon\Mvc\Model
     */
    public function findByToken($token)
    {

        $token = self::findFirst(
            array(
                'access_token = :access_token:',
                'bind' => array(
                    'access_token' => trim($token)
                )
            )
        );

        return $token ? $token->toArray() : FALSE;
    }

    /**
     * Checks whether or not token is (still) valid
     *
     * @param $token
     * @return bool
     */
    public function validateToken($token)
    {
        if (is_array($token) && isset($token['expires'])) {
            $expires = strtotime($token['expires']);
            $currentTime = time();

            if ($currentTime < $expires) {
                return true;
            }
        }

        return false;
    }

}
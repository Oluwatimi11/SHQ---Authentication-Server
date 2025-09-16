<?php

/**
 * Class ResponseMessages
 * @author Ashley Kleynhans <ashley.kleynhans@konga.com>
 */
class ResponseMessages
{
    /**
     * Error Messages
     */
    const ACCESS_DENIED = 'Access Denied';
    const METHOD_NOT_IMPLEMENTED = 'Method not implemented';
    const INTERNAL_SERVER_ERROR = 'Internal Server Error';
    const INVALID_PARAMS = 'Invalid Params';
    const UNAUTHORIZED = 'Unauthorized';
    const BAD_REQUEST = 'Bad Request';

    const TOKEN_EXPIRED = 'Access token has expired';
    const INCORRECT_SCOPE = 'Token does not have permissions to the required scope';
    const INCORRECT_SERVICE = 'Token does not have permissions to the required service';
    const INVALID_TOKEN = 'Access token is invalid';

    /**
     * Success Messages
     */
    const SUCCESS = 'Success';
}
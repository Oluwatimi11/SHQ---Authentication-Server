<?php

/**
 * Class ResponseCodes
 * @author Ashley Kleynhans <ashley.kleynhans@konga.com>
 */
class ResponseCodes
{
    const ACCESS_DENIED = 'E0001';
    const METHOD_NOT_IMPLEMENTED = 'E0002';
    const INTERNAL_SERVER_ERROR = 'E0003';
    const INVALID_PARAMS = 'E0004';
    const UNAUTHORIZED = 'E0005';
    const BAD_REQUEST = 'E0006';

    /**
     * V2 specific response codes
     */
    const INVALID_CLIENT_CREDENTIALS = 'E0007';
    const INVALID_RESPONSE_TYPE = 'E0008';
    const INVALID_AUTHORIZATION_CODE = 'E0009';
    const INVALID_SCOPE = 'E0010';
    const GRANT_TYPE_NOT_SUPPORTED = 'E0011';
    const AUTHORIZATION_CODE_EXPIRED = 'E0012';
    const INVALID_TOKEN = 'E0013';
    const INCORRECT_SCOPE = 'E0014';
    const INCORRECT_SERVICE = 'E0015';
    const TOKEN_EXPIRED = 'E0016';
}
<?php

namespace App\Helpers;

class ErrorHelper
{
    const SUCCESS = 'SUCCESS';
    const FAILED = 'FAILED';
    const SERVER_ERROR = 'SERVER_ERROR';
    const TOO_MANY_REQUEST = 'TOO_MANY_REQUEST';
    const REQUEST_TIMEOUT = 'REQUEST_TIMEOUT';
    const HTTP_UNAUTHORIZED = 'HTTP_UNAUTHORIZED';
    const HTTP_FORBIDDEN = 'HTTP_FORBIDDEN';

    public static function getError(string $errorCode, string $customMessage = '')
    {
        $res = [
            'code' => $errorCode,
            'message' => $customMessage ?: __("error.$errorCode"),
        ];
        return $res;
    }


    public static function getMessage(string $errorCode): string
    {
        return __("error.$errorCode");
    }


}

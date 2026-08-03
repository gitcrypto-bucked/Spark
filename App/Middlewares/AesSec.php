<?php

namespace App\Middlewares;

use \Core\Facades\AesCrypt;


class AesSec implements \Core\Middleware
{
    public static function handle($request)
    {
        return self::beforeAction($request);
    }

    private static function beforeAction($request)
    {
        $request = AesCrypt::encryptArray($request);
        return self::afterAction($request);
    }

    private static function afterAction($request)
    {
        $_REQUEST = $request;
        return $request;
    }
}
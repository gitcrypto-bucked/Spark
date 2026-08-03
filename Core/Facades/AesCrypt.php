<?php

namespace Core\Facades;

use \Spark\Facades\config;


class AesCrypt
{

    public function __construct()
    {
        config::env();
    }

    public static function encrypt($string)
    {
        return self::aes('encrypt', $string);
    }

    public static function decrypt($encvalue)
    {
        return self::aes('decrypt', $encvalue);
    }

    public static function encryptArray(array $array)
    {
        return array_map([self::class, 'encrypt'], $array);
    }

    public static function decryptArray(array $enc)
    {
        return array_map([self::class, 'decrypt'], $enc);
    }

    public static function decryptRequest(array $enc)
    {
        return array_map([self::class, 'decrypt'], $enc);
    }

    private static function aes($action, $string) 
    {
        $output = false;
        $encrypt_method = "AES-256-CBC";
       
        $secret_key =getenv('SECRET_KEY');
        $secret_iv = getenv('SECREAT_IV');
        #$secret_key = '?{d6B#CQI7UU&aTw';
        #$secret_iv = '2lKas<FE8y+yCNv8';
        // hash
        $key = hash('sha256', $secret_key);
        // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
        $iv = substr(hash('sha256', $secret_iv), 0, 16);
        if ( $action == 'encrypt' ) {
            $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
            $output = base64_encode($output);
        } else if( $action == 'decrypt' ) {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        }
        return $output;
    }
}
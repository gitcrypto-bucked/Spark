<?php

namespace Spark\support;

use \Spark\Facades\Storage;
define ('ESC', "\033");


class Log
{

    

    public static function __callStatic($name, $arg)
    {
         if (method_exists(self::class, $name)) {
                return self::$name(...$args);
            }
    }

    private static function ini()
    {
        static::$filename = date('d_m_y').'.log';
        static::$log = Storage::isLog(self::$filename);

    }

    public static function critical($msg)
    {
        self::ini();
        self::$log.ESC."[41m".'Critical->'.date('Y-m-d H:i:s').' - '.$msg. ESC."[0m"."\n"; 
        self::dispatch();
    }

    public static function info($msg)
    {
        self::ini();
        self::$log.="\033[1;33m".' Info->'.date('Y-m-d H:i:s').' - '.$msg."!\033\n";; 
        self::dispatch();
    }

    public static function error($msg)
    {
        self::ini();
        self::$log.="\033[1;33m".' Error->'.date('Y-m-d H:i:s').' - '.$msg."!\033\n";; 
        self::dispatch();
    }
    

    private static function dispatch()
    {
         static::$filename = date('d_m_y').'.log';
        Storage::storeLog(self::$filename, self::$log);
    }


    private static $log;
    private static $filename;
}
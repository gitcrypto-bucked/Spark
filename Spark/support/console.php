<?php

namespace Spark\support;

class console
{
    public static function info($text)
    {
        echo "\033[1;33m{$text}!\033[0m\n";
    }

    public  static function error($text)
    {
        echo "\033[31m{$text}!\033[0m\n"; 
    }

    public static function success($text)
    {
        echo "\033[34m{$text}!\033[0m\n"; 
    }


    public static function confirm(string $message = "Are you sure? (y/n): ")
    {
        while (true) 
        {
            $response = strtolower(readline($message)); // Read input and convert to lowercase

            if (in_array($response, ['y', 'yes','s'])) {
                return true;
            } elseif (in_array($response, ['n', 'no','s'])) {
                return false;
            } else 
            {
                static::error("Invalid input. Please enter 'y' or 'n'"); echo PHP_EOL;
            }
        }
    }
}
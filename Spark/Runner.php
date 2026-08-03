<?php


namespace Spark;

use \Spark\support\make;
use \Spark\support\console;
use \Spark\support\migration;

class Runner
{
    public static function dictionaty($args)
    {
        $args = array_values($args);
        if($args !=[])
        {   
            if( isset($args[1]) &&  str_contains($args[1], ':')!=false)
            {
                $todo = (explode(':',  $args[1] )); 
                static::Todo($todo, $args);
            }
            if( isset($args[1]) &&  str_contains($args[1], 'serve')!=false)
            {
                return static::server();
            }

        }    
    }

    private static function Todo($todo, $args)
    {
        switch($todo)
        {
            case array('make','controller'):
                if(!isset($args[2]))
                {
                    console::error("Sorry I can't understand.".PHP_EOL);echo PHP_EOL;
                    console::error("For the verb create plase select what. \n Example create:controller @controllerName");echo PHP_EOL;echo PHP_EOL;
                    exit;
                }
                else
                {
                    console::info("Please wait I'm creating a controller called ".$args[2]."."); echo PHP_EOL;
                    return  make::controller( $args[2]);
                }
            break;
            case array('make','model'):
                if(!isset($args[2]))
                {
                    console::error("Sorry I can't understand.".PHP_EOL);echo PHP_EOL;
                    console::error("For the verb create plase select what. \n Example create:model @modelName");echo PHP_EOL;echo PHP_EOL;
                    exit;
                }
                else
                {
                    console::info("Please wait I'm creating a model called ".$args[2]."."); echo PHP_EOL;
                    return  make::model( $args[2]);
                }
            break;
            case array('make','migration'):
                 if(!isset($args[2]))
                {
                    console::error("Sorry I can't understand.".PHP_EOL);echo PHP_EOL;
                    console::error("For the verb create plase select what. \n Example create:migration @migrationName");echo PHP_EOL;echo PHP_EOL;
                    exit;
                }
                console::info("Please wait I'm creating a migration called ".$args[2]."."); echo PHP_EOL;
                return migration::migrate($args[2]);
            break;
            case array('schedule','run'):
                try
                {
                    return include_once getcwd()."/Service/Task.php";
                }
                catch(\Exception $e)
                {
                    var_dump($e->getMessage()); exit();
                }
            break;
            case array('serve'):
               
                echo 'd';
            break;
        }
    }

    private static function server()
    {
        $port = getenv('APP_PORT');
       console::success("Servidor iniciado em  ".$port."."); echo PHP_EOL;
        shell_exec('php -S localhost:'.$port);
    }

}
<?php 

define('ROOT_PATH', getcwd());

include_once ROOT_PATH."/vendor/autoload.php";

use \Spark\Facades\config;
use \Spark\Runner;
use \Spark\support\console;

ob_start();

config::env();

global $todo;


console::info("Hello I'm cosmic.");
echo PHP_EOL;
echo PHP_EOL;

echo "  *   *   *";echo PHP_EOL;

$saudations= ['Hi', "Hello", "Howdy", "What’s up?","How’s it going", "Good Morning", "Good Night", "Good Afternun"];
$saudations = array_map('strtolower', $saudations);


if(!empty($argv[1]))
{
    $response = array_search(strtolower($argv[1]), $saudations);
    if($response !== false)
    {
        console::success(ucfirst($saudations[$response]));
    }
}


Runner::dictionaty($argv);
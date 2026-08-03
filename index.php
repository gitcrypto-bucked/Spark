<?php

define('ROOT_PATH', getcwd());

include_once ROOT_PATH."/vendor/autoload.php";

use \Spark\Facades\config;

config::env();

session_start();
session_regenerate_id(true);
date_default_timezone_set(getenv('APP_TIMEZONE'));

include_once ROOT_PATH."/routes/web.php";



?>
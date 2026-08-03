<?php

include_once ROOT_PATH."/vendor/autoload.php";

use \Spark\config;
use \Spark\Facades\Schedule;



new Schedule()->exec('podman start 8276718d9c08')->daily();

new Schedule()->exec('node /home/pedro/Documentos/YeapPLayer_V12/server.js')->daily();

<?php
    declare(strict_types=1);

    namespace Spark\Facades;

    class config
    {
        public static function env():void
        {   
            
            $env_path = ROOT_PATH."/.env";

            if(file_exists($env_path))
            {
                $file_handle = fopen($env_path, "r");
            }    

            $env = [];
            while (!feof($file_handle)) 
            {
                $line = fgets($file_handle);
                if($line!=NULL)
                {
                    $env[] =(explode('=', $line)); 
                }
            }
            for($i =0 ; $i < sizeof($env); $i++)
            {
                if(isset($env[$i][1]))
                {
                    putenv($env[$i][0].'='.@trim(preg_replace('/\s\s+/', ' ',$env[$i][1])));
                }
            }
        }
    }
<?php

namespace Spark\Facades;

include_once(ROOT_PATH."/Spark/Facades/Templates.php");

class View
{
    public static function renderTemplate(string $template, array $args = [], $message= null): void
    {
        if(str_contains($template,'.'))
        {
            $template = str_replace('.','/',$template);
        }    
        if(file_exists(ROOT_PATH."/public/view"."/".$template.'.spark.php')==true)
        {
            if($message!='' | $message !=null)
            {
                $_SESSION['flask_message'] = $message;
            }
            if(!empty($args))
            {
                extract($args);
            }
            include_once(ROOT_PATH."/public/view"."/".$template.'.spark.php');exit;
        }
    }
 
 
}

?>
<?php

namespace Spark\support;

use \Spark\support\console;

class make{

    public static function controller($name)
    {
        $name = ucfirst($name);
        $end =  "\r\n";
        $con ="<?php".$end;
        $con.="namespace App\Http\Controllers;".$end;
        $con.="use \Spark\Facades\View;".$end;
        $con.="use \Core\Auth;".$end;
        $con.="use \Spark\Facades\Redirect;".$end;
        $con.= $end;
        $con.="class {$name} extends \Core\Controller ".$end;
        $con.="{".$end;
        $con.= $end;
        $con.=" protected function beforeExecute(): void {}".$end;
        $con.= $end;
        $con.=" protected function afterExecute(): void {}";$end;
        $con.= $end;
        $con.= $end;
        $con.="}".$end;

        file_put_contents("App/Http/Controllers/{$name}.php", $con);  
        console::success("Controller {$name} created successfully.");
        exit();
    }

    public static function model($name)
    {
        $name = ucfirst($name);
        $end =  "\r\n";

        $con ="<?php".$end;
        $con.="namespace App\Http\Model;".$end;
         $con.="\r\n";
        $con.="use \Core\Facades\DB;".$end;
        $con.="\r\n";
        $con.="\r\n";
        $con.="class {$name} extends \Core\Model ".$end;
        $con.="{".$end;
        $con.="\r\n";
        $con.="\r\n";
        $con.="}".$end;

        file_put_contents("App/Http/Model/{$name}.php", $con);  
        console::success("Model {$name} created successfully.");
        exit();
    }

}
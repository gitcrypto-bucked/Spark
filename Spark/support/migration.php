<?php

namespace Spark\support;

use \Core\Facades\DB;
use \Spark\Facades\PDO;
use \Spark\Facades\config;
use \Spark\support\console;

class migration
{
 
    protected function __construct()
    {
        config::env();
    }


    public static function migrate($name)
    {
        $conn = PDO::pdo();
        $DB = getenv('DB_DATABASE');

        $directory = getcwd().'/database/migrations';

        if (is_dir($directory))
        {
            if(file_exists($directory.'/'.ucfirst($name).'.php'))
            {
                if(console::confirm('File exists do you want replace ?'))
                {
                    unlink($directory.'/'.ucfirst($name).'.php');
                }
                else 
                {
                     exit();
                }
            }      
        }


        $conn->query('USE '.ucfirst($DB));
        $stmt = $conn->query("show create table {$name}");
        $ret =  $stmt->fetch();
        $SQL = $ret['Create Table'];
        unset($conn);
        unset($stmt);

        $SQL = str_replace('CREATE TABLE','CREATE TABLE IF NOT EXISTS', $SQL);

        $name = ucfirst($name);

        $end = "\r\n";
        $mig = '<?php'.$end;
        $mig.= PHP_EOL.'namespace database\migrations;'.$end;
        $mig.=$end;
        $mig.='use \Spark\Facades\config;'.$end;
        $mig.=$end;
        $mig.='use \Spark\Facades\PDO;'.$end;
        $mig.=$end;
        $mig.="class {$name}".$end;
        $mig.='{'.$end;
        $mig.=$end;
        $mig.="\t".'public static function up()'.$end;
        $mig.="\t".'{'.$end;
        $mig.=$end;
        $mig.="\t\t".'config::env();'.$end;
        $mig.=$end;
        $mig.="\t\t".'$conn = PDO::pdo();'.$end;
        $mig.=$end;
        $mig.="\t\t".'$conn->exec("'.($SQL).'");'.$end;
        $mig.=$end;
        $mig.="\t\t".'$db = "'.getenv('DB_DATABASE').'";'.$end;
        $mig.=$end;
        $mig.="\t\t".'$stmt = $conn->query("SELECT * FROM ".$db.".users");'.$end;
        $mig.=$end;
        $mig.="\t\t".'$user = $stmt->fetchAll();'.$end;
        $mig.=$end;
        $mig.="\t\t".'if($user != [])'.$end;
        $mig.="\t\t".'{'.$end;
        $mig.=$end;
        $mig.="\t\t\t".' echo "Table users already up".PHP_EOL;die(); ';
        $mig.=$end;
        $mig.="\t\t".'}'.$end;
        $mig.="\t\t".'else echo "Table users successfully created".PHP_EOL;  die();';
        $mig.=$end;
        $mig.=$end;
        $mig.="\t".'}'.$end;
        $mig.='}'.$end;


        file_put_contents($directory.'/'.ucfirst($name).'.php', $mig);  
        console::success("Migration {$name} created successfully.");
        exit();
    }

}
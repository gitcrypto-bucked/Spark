<?php

namespace Spark\Facades;

class PDO extends \PDO
{
    public static function pdo():\PDO
    {
        switch(trim(getenv('DB_CONNECTION')))
        {
            case 'mysql': default:
                 try 
                {
                        $dsn = 'mysql:host='.trim(getenv('DB_HOST')).';dbname='.trim(getenv('DB_DATABASE'));
                        $username = trim(getenv('DB_USERNAME'));
                        $password = trim(getenv('DB_PASSWORD'));

                        $pdo = new \PDO($dsn, $username, $password);
                        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                    }
                    catch (\PDOException $e) 
                    {
                        echo "Connection failed: " . $e->getMessage(); die('Connection failed');
                    }
                    return $pdo;
            break;
            case 'postgres': case 'pgsql';
                die("PostgreSQL not supported yeat"); 
                try 
                {
                        $dsn = 'pgsql:host='.trim(getenv('DB_HOST')).';dbname='.trim(getenv('DB_DATABASE'));
                        $username = trim(getenv('DB_USERNAME'));
                        $password = trim(getenv('DB_PASSWORD'));

                        $pdo = new \PDO($dsn, $username, $password);
                        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                    }
                    catch (\PDOException $e) 
                    {
                        echo "Connection failed: " . $e->getMessage(); die('Connection failed');
                    }
                    return $pdo;
            break;          
            case 'sqlserver'; case 'mssql':
                die("SqlServer not supported yeat"); 
            break;
        }
    }
}

?>
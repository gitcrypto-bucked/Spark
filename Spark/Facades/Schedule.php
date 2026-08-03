<?php
declare(strict_types=1);

namespace Spark\Facades;
use \Spark\Facades\config;
use \Spark\support\Log;



class Schedule
{ 
    protected $exec = null;
    protected $job = null;

    public static function __callStatic($name, $arg)
    {
         if (method_exists(self::class, $name)) {
                return self::$name(...$args);
            }
    }

    public function __construct()
    {

        config::env();
    }   

    public function exec($exec)
    {
        $this->exec = $exec;
        return $this;
    }

    public function job( $className, $function)
    {
         return $this;
    }

    public function daily()
    {
        $daily = "0 0 * * *";
        return $this->make($daily);
    }

    public function hourly($hourly)
    {
        $hourly = '0 * * * * ';
         return $this->make($hourly);
    }

    public function every5mins()
    {
        $every5mins = '*/5 * * * *  ';
    }
   
    public function every10mins()
    {
        $every10mins = '*/10 * * * *';

    }
    
    public function every15mins()
    {
        $every15mins = '*/15 * * * *';

    }

    public function every20mins()
    {
        $every20mins = '*/20 * * * *';
    }

    public function every30mins()
    {
        $every30mins = '*/30 * * * *';
    }


    protected function make($when)
    {
        $existing_cron  = null;
        $path = (getcwd());
        if(!is_null($this->exec) && PHP_OS_FAMILY !='Windows')
        {
            $existing_cron = shell_exec('crontab -l 2>/dev/null');
            if(!is_null($existing_cron))
            {
                if(str_contains($existing_cron,"\n".$when." ".$this->exec))
                {
                    Log::info('cron already seted in  crontab');
                    return;
                }
                $existing_cron .= "\n".$when." ".$this->exec.PHP_EOL;
            }    
            else
            {
                $existing_cron .= "\n".$when." ".$this->exec.PHP_EOL;
            }   
            file_put_contents('/tmp/crontab.txt', $existing_cron.PHP_EOL);    
            $out = exec('crontab /tmp/crontab.txt');
        }    
    }
    

    public static function  getInstance()
    {
        self::$instance = new self;
        return self::$instance;
    }

    private static $instance = null;
}
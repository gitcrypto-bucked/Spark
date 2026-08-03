<?php 

namespace Core;
use \Core\Facades\DB;

class Model 
{

    public function __construct()
    {
       
    }
    
    public function db():\Core\Facades\DB
    {
        return DB;
    }
}


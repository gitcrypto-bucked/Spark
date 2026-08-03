<?php

namespace App\Http\Controllers;
use \Spark\Facades\View;

class Index extends \Core\Controller
{
    public function index()
    {
        return View::renderTemplate('index');
    }

    protected function beforeExecute(): void
    {

    }    
    
    protected function afterExecute(): void
    {

    }  
}

?>
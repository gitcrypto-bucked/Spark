<?php

namespace App\Http\Controllers;
use \Spark\Facades\View;
use \Core\Auth;
use \Spark\Facades\Redirect;
use \Spark\support\Log;


class Dash extends \Core\Controller
{
    public function index()
    {
        $this->beforeExecute(); 
        return View::renderTemplate('dash.index');
    }

    protected function beforeExecute(): void
    {
        if(!Auth::logged())
        {
            Redirect::to('/login');
        } 
    }    
    
    protected function afterExecute(): void
    {
    }
}
<?php

namespace App\Middlewares;


class Auth implements \Core\Middleware
{

    public static function handle($request)
    {
        return self::beforeAction($request);
    }

    private static function beforeAction($request)
    {
        switch($_SERVER['REQUEST_METHOD'])
        {
            case 'POST':
                if(!isset($_REQUEST['csrf_token']) && \Facades\CSRF::validate()!=true)
                {
                     \Spark\Facades\Redirect::back()->with('error','A página expirou.');
                }    
            break;
            case 'GET';
                if(empty($_SESSION['login']) || !isset($_SESSION['login']) && $_SERVER['REQUEST_URI'] !='/login')
                {
                    \Spark\Facades\Redirect::to('login'); ;
                }    
                // if(\Core\Auth::logged())
                // {
                    
                // }    
            break;
        }
        return $request;
        
    }

    private static function afterAction($request)
    {
        return $request;
    }

   
}
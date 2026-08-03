<?php

namespace App\Http\Controllers;
use \Spark\Facades\View;
use \Core\Auth;
use \Spark\Facades\Redirect;
use \Service\UserLogged;


class AuthController extends \Core\Controller
{
    public function index()
    {
        return View::renderTemplate('auth.login');
    }

    public function attempt($request)
    {
        $request = \Core\Facades\AesCrypt::decryptRequest($request);
        $validation = [
            'email' => 'required',
            'password' => 'required:6'
        ];
        if(Auth::validade($request, $validation) && Auth::attempt($request))
        {
            new UserLogged(Auth::user()['name'], Auth::user()['email']);
            return Redirect::to('dash');
        }
        else 
        {
            return Redirect::to('login')::with('error','Usuário ou senha inválido');
        }    
    }

    public function logout($request)
    {
        Auth::logout();
        Redirect::to('login');
    }

    protected function beforeExecute(): void
    {

    }    
    
    protected function afterExecute(): void
    {

   
    }  
}

?>
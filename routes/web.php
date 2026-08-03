<?php

use \Spark\Facades\Route;
use \App\Http\Controllers\Index;
use \Core\Auth;

$route = new Route();
$dispatch = new  \Spark\Facades\Dispatch();


$route->get( '/', function() use($dispatch) 
{
     $dispatch->handle($dispatch::CALLABLE, "App\Http\Controllers\Index@index" ,$_REQUEST); 
});


$route->get('/login', function() use($dispatch) 
{
     $dispatch->handle($dispatch::CALLABLE, "App\Http\Controllers\AuthController@index" ,$_REQUEST); 
});

$route->before('POST', '/login', function()
{
    \App\Middlewares\Auth::handle($_REQUEST);
    \App\Middlewares\AesSec::handle($_REQUEST);
});

$route->post( '/login', function() use($dispatch) 
{
    $dispatch->handle($dispatch::CALLABLE, "App\Http\Controllers\AuthController@attempt" ,$_REQUEST); 
});

$route->before('GET','/dash', function(){
      \App\Middlewares\Auth::handle($_REQUEST);
});

$route->get('/dash', function() use($dispatch) 
{
     $dispatch->handle($dispatch::CALLABLE, "App\Http\Controllers\Dash@index" ,$_REQUEST); 
});

$route->before('GET','/logout', function(){
      \App\Middlewares\Auth::handle($_REQUEST);
});

$route->get('/logout', function() use($dispatch) 
{
     $dispatch->handle($dispatch::CALLABLE, "App\Http\Controllers\AuthController@logout" ,$_REQUEST); 
});

try 
{
    $route->run();
}
catch(\Exception $e) 
{ 
    echo $e->getMessage();
 }
<?php

namespace Core\Facades;
use \Spark\Facades\Redirect;

class Request
{
    public static function validade(array $validation)
	{
        if(!empty($_REQUEST))
        {
            $request = $_REQUEST;
        }   
		foreach(@$validation as $k => $v)
		{
			if(!isset($request[$k]) || is_null($request[$k]))
			{
				 Redirect::with('error',"Verifique os campos preenchidos,{$request[$k]}");
				 Redirect::back(); 
			}
			$rules = explode(':', $v);
			if(isset($rules[1]))
			{
				$rule = $rules[1];
				if((strlen($request[$k]) < intval($rules))!=false )
				{
					header('Location: '.Redirect::back()->with('error',"Verifique os campos preenchidos,{$request[$k]}"));
				}
			}
			return true;		
	
		}
	}
}
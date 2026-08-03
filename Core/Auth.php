<?php

namespace Core;
use \Spark\Facades\Redirect;
use \Core\Facades\DB;
use \Spark\Facades\DBA;

class Auth
{
    public static function validade(array $request, $validation)
	{
		foreach(@$validation as $k => $v)
		{
			if(!isset($request[$k]) || is_null($request[$k]))
			{
				 Redirect::with('error',"Verifique os campos preenchidos,{$request[$k]}");
				 Redirect::back(); 
			}
			$rules = explode(':', $v);
			if(isset($rules[1]) && !is_null($rules[1]))
			{
				$rule = $rules[1];
				if((strlen($request[$k]) < intval($rule))!=false )
				{
					Redirect::with('error',"Verifique os campos preenchidos,{$request[$k]}");
					Redirect::back(); 
					return false;
				}
			}
			return true;	
		}
		return false;
	}

    public static function attempt(array $request =[])
	{
        $user = DB::table('user')::where('email','=',$request['email'])::where('active','=',"1")::get();
		if(isset($user[0]) && !empty($user) && $user[0]['password']!='' && \Core\Facades\Hash::verify($request['password'], $user[0]['password'] )!=false )
		{
			Auth::register( $user[0]['name'], $user[0]['id']);
			return true;
		}
		else
		{
			return false;
		}
	}

    public static function register(string $name, int $user_id): void
	{
		session_unset();
		$now = new \DateTime(); // Get current date and time
		$now->add(new \DateInterval('PT5H')); // Add 5 hours
		$expire = $now->format('Y-m-d H:i:s'); // Format the result
		$sessid = md5($name.time());
		
		session_regenerate_id(true);
		$_SESSION['login'] = array(
			'uuid' => $sessid,
			'uagent' => hash('sha3-224', $_SERVER["HTTP_USER_AGENT"]),
			'name' => $name,
			'user_id'=>$user_id,
			'expire_at'=>$expire
		);
		$dt = DB::table('session')::onDuplicateKeyInsert([
			'uuid' => $sessid,
			'uagent' => hash('sha3-224', $_SERVER["HTTP_USER_AGENT"]),
			'user_id'=>$user_id,
			'created_at'=> date('Y-m-d H:i:s'),
			'active' => '1',
			'expire_at'=>$expire
		]);
	}

    public static function logged(): ?bool
	{
		if(isset($_SESSION['login']['uuid']) && !empty($_SESSION['login']))
		{
			if(strtotime($_SESSION['login']['expire_at']) <=  strtotime(Date('Y-m-d H:i:s')))
			{
				Redirect::with('info','Sua sessão expirou por favor logue novamente');
				return Redirect::to('logout'); exit;
			}
			$result =  DB::table('session')::where('uuid', 'LIKE', $_SESSION['login']['uuid'])::get();
			if($result)
			{
				return true;
			}	
			else return false; exit;
		}
		else
		{
			return false; exit;
		}
	}

	public static function id()
	{
		if(isset($_SESSION['login']['uuid']) && !empty($_SESSION['login']))
		{
			return @DB::select(['id'])::table('user')::where('id','=',$_SESSION['login']['user_id'])::get()[0];
		}
	}

	public static function user()
	{
		if(isset($_SESSION['login']['uuid']) && !empty($_SESSION['login']))
		{
			$id = $_SESSION['login']['user_id'];
			$user =  DB::table('user')::where('id','=',$id)::get();
			return $user[0];
		}
	}

	public static function check()
	{
		if(static::logged()!=true)
		{
			echo "<script>window.location.href='".Redirect::url('login')."'</script>";
		}
	}

	public static function logout()
	{
		if (isset($_SESSION['login']['uuid']) && $_SESSION['login']['uuid'] != '') 
		{
			# apaga sessao do banco
			DB::table('session')::where('uuid', 'LIKE', @$_SESSION['login']['uuid'])::delete();
			unset($_SESSION['login']['uuid']);
		}

		$params = session_get_cookie_params();
		setcookie(session_name(), "", time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
		if (session_status() == PHP_SESSION_ACTIVE ) {
			// No session has been started, so start one
			session_unset();
			session_write_close();
			$_COOKIE = array();
			unset($_COOKIE);
		}
	}
}

?>
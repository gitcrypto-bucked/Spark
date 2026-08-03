<?php


    function url($to)
    {
        return base_url(true, false, false).$to;
    }

    function asset($file)
    {
        return (base_url(true, false, false).'public/'.$file);
    }  
     
     function base_url($atRoot=FALSE, $atCore=FALSE, $parse=FALSE)
    {
        if (isset($_SERVER['HTTP_HOST'])) {
            $http = isset($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off' ? 'https' : 'http';
            $hostname = $_SERVER['HTTP_HOST'];
            $dir =  str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
            $core = preg_split('@/@', str_replace($_SERVER['DOCUMENT_ROOT'], '', realpath(dirname(__FILE__))), -1, PREG_SPLIT_NO_EMPTY);
            $core = $core[0];
            $tmplt = $atRoot ? ($atCore ? "%s://%s/%s/" : "%s://%s/") : ($atCore ? "%s://%s/%s/" : "%s://%s%s");
            $end = $atRoot ? ($atCore ? $core : $hostname) : ($atCore ? $core : $dir);
            $base_url = sprintf( $tmplt, $http, $hostname, $end );
        }
        else $base_url = 'http://localhost/';
        
        if ($parse) 
        {
            $base_url = parse_url($base_url);
            if (isset($base_url['path'])) if ($base_url['path'] == '/') $base_url['path'] = '';
        }
        
        return $base_url;
    }

     function sayHello($name)
    {
        $hora = date('H');
        $saudacao = null;
        if($hora <12 && $hora>=6) $saudacao = "Bom dia";
        if($hora >=12 && $hora<18) $saudacao = "Boa tarde";
        if($hora >=18 && $hora <=23) $saudacao = "Boa noite";
        if($hora <6 && $hora>=0) $saudacao = "Boa madrugada";
        echo $saudacao.", ".$name;
    }

    function csrf()
    {
        return \Spark\Facades\CSRF::generate();
    }

    function csrf_token()
    {
        return '<input type="hidden" name="csrf_token" value="'.csrf().'">';
    }

     function template($file)
    {
         include_once(ROOT_PATH."/public/view/templates"."/".$file.'.spark.php');
    }

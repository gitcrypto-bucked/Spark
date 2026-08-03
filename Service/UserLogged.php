<?php

namespace Service;

use \Spark\Facades\Storage;

class UserLogged extends \Service\SendMail
{
    
    
    public function __construct($name, $email)
    {
        return $this->dispatch($name, $email );
    }

    protected function dispatch($name, $email )
    {
        $assunto = 'Login realizado com sucesso';
        $date = date('d/m/Y H:i');
        $template = Storage::template('login.php');
        $template = str_replace('$NOME', $name,$template);
        $template = str_replace('$DATA', $date, $template );
        return $this->sendMail($email, $name, $assunto, $template);
    }

    protected function sendMail($to, $user, $assunto, $template)
    {
        return parent::sendMail($to, $user, $assunto, $template);
    }
}
<?php
namespace Core;


  use \Spark\Facades\Route;
  use \Core\Auth;

class NavbarGenerator
{
    public function __construct()
    {
        return $this->create();
    }


    protected function create()
    {
        $html='<div class="container">';
        $html.=' <nav class="navbar navbar-expand-lg navbar-light py-3 px-4">';
        if(Auth::logged())
        {
            $html.='<a class="navbar-brand fw-bold text-primary" href="'.url('dash').'"><i class="bi bi-lightning-charge"></i> SparkUI</a>';
            $html.='<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>';
                $html.='<div class="collapse navbar-collapse" id="navbarNav">';
                    $html.='<ul class="navbar-nav ms-auto gap-2 align-items-lg-center">';

                    $html.=' <li class="nav-item"> <a class="nav-link active" aria-current="page" href="'.url('dash').'">Home</a>  </li>';
                    $html.=' <li class="nav-item"> <a class="nav-link" href="#features">Features</a> </li>';
                    $html.='<li class="nav-item"> <a class="nav-link" href="#pricing">Pricing</a></li>';
                    $html.='<li class="nav-item ms-lg-2"><a class="btn btn-danger rounded-pill px-4" href="'.url('logout').'">Sair</a></li>';
                    $html.='</ul>';
                $html.='</div>';
            $html.=' </nav>';
            $html.='</div>';
        } 
        else
        {
            $html.='<a class="navbar-brand fw-bold text-primary" href="'.url('').'"><i class="bi bi-lightning-charge"></i> SparkUI</a>';
            $html.='<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>';
           $html.='<div class="collapse navbar-collapse" id="navbarNav">';
                $html.='<ul class="navbar-nav ms-auto gap-2 align-items-lg-center">';
                    $html.=' <li class="nav-item"> <a class="nav-link active" aria-current="page" href="'.url('').'">Home</a>  </li>';
                    $html.=' <li class="nav-item"> <a class="nav-link" href="#features">Features</a> </li>';
                    $html.='<li class="nav-item"> <a class="nav-link" href="#pricing">Pricing</a></li>';
                    $html.='<li class="nav-item ms-lg-2"><a class="btn btn-primary rounded-pill px-4" href="'.url('login').'">Login</a></li>';
                $html.='</ul>';
            $html.='</div>';
             $html.=' </nav>';
        $html.='</div>';
        }
       
         echo($html);
    }
}


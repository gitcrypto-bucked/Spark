<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php
    use \Spark\Facades\Route;

    if(Route::is('/'))
    {
        echo '<title>Index</title>';
    } 
    if(Route::is('login'))
    {
        echo '<title>Login</title>';
    }  
    if(Route::is('dash'))
    {
        echo '<title>Dash</title>';
    }  

  ?>
  <!-- Bootstrap 5.3 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">
  <?php if(!Route::is('login')): ?>
      <link href="<?=asset('css/style.css')?>" rel="stylesheet">
    <?php else: ?>
      <link href="<?=asset('css/login.css')?>" rel="stylesheet">
    <?php endif;?>  
</head>
<body>
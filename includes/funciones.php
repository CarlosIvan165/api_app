<?php 

define('TEMPLATES_URL', __DIR__ . '/templates');



function incluirTemplate( $nombre, $inicio = false ){

    /* echo TEMPLATES_URL . "/${nombre}.php"; */
    include TEMPLATES_URL . "/{$nombre}.php";
}

function estaAutenticado(){
    session_start();
    
    if(!$_SESSION['login']){
        header('Location: /');
    }
}

function debuguear($variable){
    echo"<pre>";
    var_dump($variable);
    echo"</pre>";
    exit;
}

// Escapa / sanitizar el HTML
function s($html) : string{
    $s = htmlspecialchars($html);
    return $s;
}
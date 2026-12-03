<?php 
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

require_once __DIR__ . "/respuesta.php";

function usuarioActual(){
    return $_SESSION['usuario'] ?? null;
}

function exigirLogin(){
    if(usuarioActual() === null){        
        $_SESSION['aviso'] = ['tipo' => 'warning', 'texto' => 'Tienes que iniciar sesión para continuar'];
        header('Location: /login.php');        
        exit;
    }
}

function exigirLoginAPI(){
    if(usuarioActual() === null){
        $_SESSION['aviso'] = ['tipo' => 'warning', 'texto' => 'Tienes que iniciar sesión para continuar'];
        responderError("No hay sesión", 401);
    }

}

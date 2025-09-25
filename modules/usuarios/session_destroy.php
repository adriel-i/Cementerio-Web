<?php

session_start(); // Inicia la sesión

// Destruye todas las variables de sesión
$_SESSION = array(); 

// Si se usa cookies de sesión, eliminarlas
if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 42000, "/");
}

// Finalmente, destruir la sesión
session_destroy();

// Redirigir a la página de login o inicio
header("Location: ../../index.php"); 
?>

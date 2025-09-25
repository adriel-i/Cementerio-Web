<?php

require_once "../../class/Usuario.php";

// -> Recibo parametro
$user = $_POST['usuario'];
$pass = $_POST['password'];

// -> Ejecuto funcion para traer dato
$acceso = Usuario::validarLogin($user, $pass);
// -> Obtengo nombre
// $acceso = $usuario->getLogueado();

echo ($acceso);

?>
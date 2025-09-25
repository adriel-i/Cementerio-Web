<?php

require_once "../../class/Usuario.php";

// -> Recibo parametro
$user = $_POST['usuario'];

// -> Ejecuto funcion para traer dato
$usuario = Usuario::consultarUsuario($user);

// -> Obtengo nombre
$nombre = $usuario->getNombre();

echo ($nombre);

?>
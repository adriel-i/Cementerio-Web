<?php

require_once "../../class/Usuario.php";

// -> Recibo parametro
$user = $_GET['user'];
$modulo = 285;


// -> Ejecuto funcion para traer dato
$usuario = Usuario::loguearUsuario($user, $modulo);

if ($usuario->getLogueado()) {
	session_start();

	$_SESSION['usuario'] = $usuario;

	header("location: ../../index.php");
} else {
	header("location: ../../index.php?error=" . ERROR_LOGIN_CODE);
}


?>
<?php

require_once "../../class/Usuario.php";


if (!isset($_POST['user']) || !isset($_GET['redir'])) {
    echo "Error de Permiso: Parámetros faltantes.";
    exit;
}

// -> Recibo parametro
$user = $_POST['user'];
$redirect = $_GET['redir'];
$modulo = 285;

// -> Ejecuto funcion para traer dato
$usuario = Usuario::loguearUsuario($user, $modulo);

if ($usuario->getLogueado()) {
	session_start();
	$_SESSION['usuario'] = $usuario;

	header("Location: $redirect"."?exito=4&msj=Bienvenido <br>". $usuario->getNombre());
	exit();
} else {
	header("Location: $redirect?error=" . ERROR_LOGIN_CODE);
	exit();
}


?>
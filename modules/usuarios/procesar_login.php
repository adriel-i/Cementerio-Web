<?php

require_once "../../configs.php";
require_once "../../class/Usuario.php";

$username = $_POST['user'];
$password = $_POST['password'];

// $usuario = Usuario::login($username, $password);
$usuario = Usuario::consultarUsuario($username, $password);


if ($usuario->getLogueado()) {
	session_start();

	$_SESSION['usuario'] = $usuario;

	header("location: ../../index.php");

} else {
	header("location: ../../index.php?error=" . ERROR_LOGIN_CODE);
}

?>

<?php

require_once "../../class/DocumentoExpediente.php";


require_once "../../class/Usuario.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}

// -> DEFINO PARAMETROS
$idExpForm = $_POST['id'];

$docExp = new DocumentoExpediente;
$docExp->darBaja($idExpForm);

echo($idExpForm);

// header("location: ../../index.php?exito=3&msj=Los datos se han eliminado correctamente");
exit();

?>





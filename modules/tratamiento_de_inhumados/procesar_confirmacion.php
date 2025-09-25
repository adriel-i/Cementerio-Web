<?php

require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Expediente.php";
require_once "../../class/ExpedienteTramite.php";
require_once "../../class/ContribuyenteExpForm.php";
require_once "../../class/AuditoriaExpForm.php";
require_once "../../class/Usuario.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}

// - - - - - - - - - - INSERCION DE LOCALIZACION - - - - - - - - - - 

// -> RECIBO PARAMETROS DE LOCALIZACION
$idExpediente = $_GET['idExpForm'];

// -> CREO OBJETO
$expForm = new Expediente();
$expForm->setConfirmado(1);

// -> EJECUTO FUNCION DE GUARDADO Y RECUPERO ID
$expForm->confirmarExpediente($idExpediente);


// - - - - - - - - - - INSERCION DE AUDITORIA - - - - - - - - - - 

// -> RECIBO PARAMETROS
$idUser = $usuario->getUsuario();
$fecha = date("d-m-Y");
$idAccion = 5;

// -> CREO OBJETO
$audExpForm = new auditoriaExpForm();
$audExpForm->setUsuario($idUser);
$audExpForm->setFecha($fecha);
$audExpForm->setIdExpForm($idExpediente);
$audExpForm->setIdAccion($idAccion);

// -> EJECUTO FUNCION DE GUARDADO
$audExpForm->guardar();

header("location: ../listado_inhumados/listado.php?exito=2&msj=Expediente Confirmado");
exit;

?>



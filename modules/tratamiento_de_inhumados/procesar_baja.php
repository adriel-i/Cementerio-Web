<?php

require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Expediente.php";
require_once "../../class/ExpedienteTramite.php";
require_once "../../class/ContribuyenteExpForm.php";
require_once "../../class/AuditoriaExpForm.php";
require_once "../../class/DocumentoExpediente.php";
require_once "../../class/Usuario.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}

// -> RECIBO PARAMETROS
$idExpediente = $_GET['idExpForm'];

// - - - - - - - - - - INSERCION DE AUDITORIA - - - - - - - - - - 

$idUser = $usuario->getUsuario();
$fecha = date("d-m-Y");
$idAccion = 3;

// -> CREO OBJETO
$audExpForm = new auditoriaExpForm();
$audExpForm->setUsuario($idUser);
$audExpForm->setFecha($fecha);
$audExpForm->setIdExpForm($idExpediente);
$audExpForm->setIdAccion($idAccion);

// -> EJECUTO FUNCION DE GUARDADO
$audExpForm->guardar();

// - - - - - - - - - - BAJA EXPEDIENTE TRAMITE - - - - - - - - - - 

$expedienteTramite = new ExpedienteTramite;
$expedienteTramite->darBaja($idExpediente);

// - - - - - - - - - - BAJA CONTRIBUYENTES EXP FORM - - - - - - - - - - 

$conExpForm = new ContribuyenteExpForm;
$conExpForm->darBaja($idExpediente);

// - - - - - - - - - - BAJA LOCALIZACION - - - - - - - - - - 

$localizacion = LocalizacionInhumado::obtenerPorExpediente($idExpediente);
$idloc = $localizacion->getIdLocInhumado();

$locInhumado = new LocalizacionInhumado;
$locInhumado->darBaja($idloc);

// - - - - - - - - - - BAJA DOCUMENTOS EXPEDIENTES - - - - - - - - - - 

$docExp = new DocumentoExpediente;
$docExp->darBajaPorExp($idExpediente);

// - - - - - - - - - - BAJA CONTRIBUYENTES EXPEDIENTE - - - - - - - - - - 

$expForm = new Expediente;
$expForm->darBaja($idExpediente);

header("location: ../listado_inhumados/listado.php?exito=3&msj=Los datos se han eliminado correctamente");
exit;

?>


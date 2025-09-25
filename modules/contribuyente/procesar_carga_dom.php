<?php 
require_once "../../class/Usuario.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/ContribuyenteDomicilio.php";
require_once "../../class/Barrio.php";
require_once "../../class/Calle.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}

// :::CONTRIBUYENTE DOMICILIO
$idCon = $_POST['idCon'];
$idBarrio = $_POST['idBar'];
$idCalle = $_POST['idCal'];
$altura = $_POST['altura'];
$domicilio = $_POST['domicilio'];

// -> CREO OBJETO
$conDom = new ContribuyenteDomicilio();

$conDom->setIdIdContribuyente($idCon);
$conDom->setCodBar($idBarrio);
$conDom->setCodCal($idCalle);
$conDom->setAltura($altura);
$conDom->setDomicilio($domicilio);

$sql = $conDom->guardar();

// -> CONSULTAR BARRIO Y CALLE POR ID
$barrio = Barrio::obtenerPorId($idBarrio);
$calle = Calle::obtenerPorId($idCalle);



// echo("B.° " . $barrio->getDetalle() . ", C/ " . $calle->getDetalle() . ", N° " . $altura . " ,Det:" . $domicilio);
echo($sql);


// REDIRIGIR
// header("location: ../tratamiento_de_inhumados/form_inhumacion.php?exito=1&msj=Los datos se han cargado correctamente");
exit;

?>

<?php 
require_once "../../class/Usuario.php";
require_once "../../class/Contribuyente.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}

// -> RECIBO PARAMETROS
$idCon = $_POST['idCon'];
$conTelefono = $_POST['conTel'];
$conEmail = $_POST['conEmail'];

// -> CREO OBJETO
$contribu = new Contribuyente();
$contribu->setTelefono($conTelefono);
$contribu->setMail($conEmail);

// -> GUARDAR
$sql = $contribu->modificarCel($idCon);


// -> RESPUESTA PARA IMPRIMIR
echo($sql);

exit();

?>

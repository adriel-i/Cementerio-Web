<?php 
require_once "../../class/Usuario.php";
require_once "../../class/DocumentoExpediente.php";


session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}


// $idExpForm = $_POST['numIdExpForm'];
$idExpForm = $_POST['idExpediente'];

if ($idExpForm > 0) {
	$archivo = $_FILES['archivo'];

	$nombreArchivo = $archivo['name'];
	$tipo = $archivo['type'];
	$contenido = file_get_contents($archivo['tmp_name']);

	// -> CREO OBJETO
	$docExp = new DocumentoExpediente();

	$docExp->setNombreArchivo($nombreArchivo);
	$docExp->setTipo($tipo);
	$docExp->setContenido($contenido);
	$docExp->setIdExpForm($idExpForm);


	$docExp->guardar();

	// echo($idExpForm . "-" . $nombreArchivo . "-" . $tipo);
	header("location: form_documentos.php?proceso=success&msj=Archivo agregado correctamente!");

} else {
	header("location: form_documentos.php?proceso=error&msj=No se asoció un expediente");
	
}



?>

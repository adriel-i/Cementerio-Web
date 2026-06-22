<?php 

require_once "../../class/Usuario.php";
require_once "../../class/DocumentoExpediente.php";

session_start(); 
if (isset($_SESSION['usuario'])) {
    $usuario = $_SESSION['usuario'];
}

$idExpForm = $_POST['idExpediente'];

if ($idExpForm <= 0) {
    header("location: form_documentos.php?proceso=error&msj=No se asoció un expediente");
    exit; // Importante añadir exit después de un header
}

// --- VALIDACIÓN DE SUBIDA DE ARCHIVO ---
// 1. Revisar que el archivo exista y que no haya error
if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] != UPLOAD_ERR_OK) {
    
    $msj = "Error al subir el archivo: ";
    
    // 2. Dar un mensaje de error específico
    switch ($_FILES['archivo']['error']) {
        case UPLOAD_ERR_INI_SIZE:
            $msj .= "El archivo es más grande que el límite del servidor";
            break;
        case UPLOAD_ERR_FORM_SIZE:
            $msj .= "El archivo es más grande que el límite del formulario.";
            break;
        case UPLOAD_ERR_PARTIAL:
            $msj .= "El archivo se subió parcialmente.";
            break;
        case UPLOAD_ERR_NO_FILE:
            $msj .= "No se seleccionó ningún archivo.";
            break;
        default:
            $msj .= "Ocurrió un error desconocido (Código: " . $_FILES['archivo']['error'] . ")";
    }

    header("location: form_documentos.php?proceso=error&msj=" . urlencode($msj));
    exit;
}

// --- FIN DE LA VALIDACIÓN ---

// Si llegamos aquí, el archivo se subió bien
$archivo = $_FILES['archivo'];

$nombreArchivo = $archivo['name'];
$tipo = $archivo['type'];
$contenido = file_get_contents($archivo['tmp_name']); // Ahora esto debería funcionar

// Verificación extra por si acaso
if ($contenido === false) {
    header("location: form_documentos.php?proceso=error&msj=" . urlencode("Error: No se pudo leer el archivo temporal."));
    exit;
}

// -> CREO OBJETO
$docExp = new DocumentoExpediente();
$docExp->setNombreArchivo($nombreArchivo);
$docExp->setTipo($tipo);
$docExp->setContenido($contenido);
$docExp->setIdExpForm($idExpForm);

$docExp->guardar();

header("location: form_documentos.php?proceso=success&msj=Archivo agregado correctamente!");








// require_once "../../class/Usuario.php";
// require_once "../../class/DocumentoExpediente.php";


// session_start(); 
// if (isset($_SESSION['usuario'])) {
// 	$usuario = $_SESSION['usuario'];
// }


// // $idExpForm = $_POST['numIdExpForm'];
// $idExpForm = $_POST['idExpediente'];

// if ($idExpForm > 0) {
// 	$archivo = $_FILES['archivo'];

// 	$nombreArchivo = $archivo['name'];
// 	$tipo = $archivo['type'];
// 	$contenido = file_get_contents($archivo['tmp_name']);

// 	// -> CREO OBJETO
// 	$docExp = new DocumentoExpediente();

// 	$docExp->setNombreArchivo($nombreArchivo);
// 	$docExp->setTipo($tipo);
// 	$docExp->setContenido($contenido);
// 	$docExp->setIdExpForm($idExpForm);


// 	$docExp->guardar();

// 	// echo($idExpForm . "-" . $nombreArchivo . "-" . $tipo);
// 	header("location: form_documentos.php?proceso=success&msj=Archivo agregado correctamente!");

// } else {
// 	header("location: form_documentos.php?proceso=error&msj=No se asoció un expediente");
	
// }




?>

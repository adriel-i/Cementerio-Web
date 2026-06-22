<?php 
require_once "../../class/Usuario.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/ContribuyenteDomicilio.php";


session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}


$proceso ="";
// 1. Verificar si 'proceso' está en $_POST (esto ocurre con la llamada AJAX)
if (isset($_POST['proceso'])) {
    $proceso = $_POST['proceso'];
} 
// 2. Si no está en $_POST, verificar si está en $_GET (esto ocurre con el envío directo del formulario HTML)
elseif (isset($_GET['proceso'])) {
    $proceso = $_GET['proceso'];
}
// 3. Si no está en ninguna parte, redirigir o manejar el error.
else {
    header("location: ../tratamiento_de_inhumados/form_inhumacion.php?error=1&msj=Error%20de%20procesamiento");
    exit();
}


// $proceso = $_POST['proceso'];

// :::INHUMADO
if ($proceso == "INH") {
	// -> RECIBO PARAMETROS
	$inhCuit = $_POST['numCuitInh'];
	$inhAyN = $_POST['txtAyNInh'];
	$inhFecNac = $_POST['txtFechaNacINH'];
	$inhSexo = $_POST['cboSexoInh'];
	$inhEstadoCivil = $_POST['cboEstCivInh'];

	$expCuit = explode("-", $inhCuit);
	$inhDni = $expCuit[1]; 

	// -> CREO OBJETO
	$conInh = new Contribuyente();
	$conInh->setCuit(str_replace("-", "", $inhCuit));
	$conInh->setNombre($inhAyN);
	$conInh->setFechaNacimiento($inhFecNac);
	$conInh->setSexo($inhSexo);
	$conInh->setIdEstadoCivil($inhEstadoCivil);
	$conInh->setNroDni($inhDni);

	$conInh->setMail("");
	$conInh->setTelefono(0);

	// -> EJECUTO FUNCION DE GUARDADO Y RECUPERO ID
	$conInh->guardar();

	$respuesta = [
    "INH" => []
	];

	$respuesta["INH"][] = [
	    "dni" => $inhDni,
	];

	// Convertir a JSON y enviar
	header('Content-Type: application/json');
	echo json_encode($respuesta);
	exit();
} 

// :::RESPONSABLE
elseif ($proceso == "RES") {
	// :::CONTRIBUYENTE
	// -> RECIBO PARAMETROS
	$resCuit = $_POST['numCuitRes'];
	$resAyN = $_POST['txtAyNRes'];
	$resFecNac = $_POST['txtFechaNacRes'];
	$resSexo = $_POST['cboSexoRes'];
	$resEstadoCivil = $_POST['cboEstCiv'];
	$resMail = $_POST['txtEmail'];
	$resTelefono = $_POST['numTel'];

	$resExpCuit = explode("-", $resCuit);
	$resDni = $resExpCuit[1]; 

	// -> CREO OBJETO
	$conRes = new Contribuyente();
	$conRes->setCuit(str_replace("-", "", $resCuit));
	$conRes->setNombre($resAyN);
	$conRes->setFechaNacimiento($resFecNac);
	$conRes->setSexo($resSexo);
	$conRes->setIdEstadoCivil($resEstadoCivil);
	$conRes->setMail($resMail);
	$conRes->setTelefono($resTelefono);
	$conRes->setNroDni($resDni);


	// -> EJECUTO FUNCION DE GUARDADO Y RECUPERO ID
	$idCon = $conRes->guardar();

	// :::CONTRIBUYENTE DOMICILIO
	$idBarrio = $_POST['cboBarrio'];
	$idCalle = $_POST['cboCalle'];
	$altura = $_POST['txtAltura'];
	$domicilio = $_POST['txtDomicilio'];

	// -> CREO OBJETO
	$conDom = new ContribuyenteDomicilio();

	$conDom->setIdIdContribuyente($idCon);
	$conDom->setCodBar($idBarrio);
	$conDom->setCodCal($idCalle);
	$conDom->setAltura($altura);
	$conDom->setDomicilio($domicilio);

	$conDom->guardar();

	// -> CONSULTAR BARRIO Y CALLE POR ID
	$barrio = Barrio::obtenerPorId($idBarrio);
	$calle = Calle::obtenerPorId($idCalle);


	//  DNI - APELLIDO Y NOMBRE - CELULAR - DOMICILIO
	$respuesta = [
		"RES" => []
	];

	$respuesta["RES"][] = [
        "dni" => $resDni,
    ];
	
	// Convertir a JSON y enviar
	header('Content-Type: application/json');
	echo json_encode($respuesta);
	exit();
}


// REDIRIGIR
// header("location: ../tratamiento_de_inhumados/form_inhumacion.php?exito=1&msj=Los datos se han cargado correctamente");



?>

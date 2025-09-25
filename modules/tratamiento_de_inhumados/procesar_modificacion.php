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
$idExpediente = $_POST['idExpForm'];

$idLocInhumado = $_POST['idLocInhumado'];
$cuidad = $_POST['txtCiudad'];
$provincia = $_POST['txtProvincia'];
$idCementerio = $_POST['cboCementerio'];

$AreaSepultura = $_POST['cboAreaSepultura'];
$areaSepulturaValor = $_POST['txtAreaSepultura'];

$DisSepultura = $_POST['cboDisSepultura'];
$disSepulturaValor = $_POST['txtDisSepultura'];

$TipoSepultura = $_POST['cboTipoSepultura'];
$tipoSepulturaValor = $_POST['txtTipoSepultura'];

// -> CREO OBJETO
$localizacion = new LocalizacionInhumado();
$localizacion->setCiudad($cuidad);
$localizacion->setProvincia($provincia);
$localizacion->setIdCementerio($idCementerio);

switch ($AreaSepultura) {
    case "SECTOR":
		$localizacion->setSector($areaSepulturaValor);
		break;
    case "SOLAR":
        $localizacion->setSolar($areaSepulturaValor);
		break;
}

switch ($DisSepultura) {
    case "LADO":
		$localizacion->setLado($disSepulturaValor);
		break;
    case "FILA":
        $localizacion->setFila($disSepulturaValor);
		break;
}

switch ($TipoSepultura) {
    case "TUMBA":
		$localizacion->setTumba($tipoSepulturaValor);
		break;
    case "NICHO":
        $localizacion->setNicho($tipoSepulturaValor);
		break;
	case "PARCELA":
        $localizacion->setParcela($tipoSepulturaValor);
		break;
	case "NICHERA":
        $localizacion->setNichera($tipoSepulturaValor);
		break;
	case "PANTEON":
        $localizacion->setPanteon($tipoSepulturaValor);
		break;
}

// -> EJECUTO FUNCION DE GUARDADO Y RECUPERO ID
$localizacion->modificar($idLocInhumado);

// - - - - - - - - - - INSERCION DE AUDITORIA - - - - - - - - - - 

// -> RECIBO PARAMETROS
$idUser = $usuario->getUsuario();
$fecha = date("d-m-Y");
$idAccion = 2;

// -> CREO OBJETO
$audExpForm = new auditoriaExpForm();
$audExpForm->setUsuario($idUser);
$audExpForm->setFecha($fecha);
$audExpForm->setIdExpForm($idExpediente);
$audExpForm->setIdAccion($idAccion);

// -> EJECUTO FUNCION DE GUARDADO
$audExpForm->guardar();

header("location: ../../index.php?exito=2&msj=Los datos se han modificado correctamente");
exit;

?>



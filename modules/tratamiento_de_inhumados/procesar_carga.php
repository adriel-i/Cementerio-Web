<?php

require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Expediente.php";
require_once "../../class/ExpedienteTramite.php";
require_once "../../class/ContribuyenteExpForm.php";
require_once "../../class/AuditoriaExpForm.php";
require_once "../../class/Usuario.php";
require_once "../../class/SubRubro.php";
require_once "../../class/TipoTramiteExpediente.php";
require_once "../../class/Liquidacion.php";




session_start(); 
if (isset($_SESSION['usuario'])) {
	$usuario = $_SESSION['usuario'];
}


// - - - - - - - - - - INSERCION DE LOCALIZACION - - - - - - - - - - 

// -> RECIBO PARAMETROS DE LOCALIZACION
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
	case "BAJOTIERRA":
        $localizacion->setBajoTierra($areaSepulturaValor);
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
$idLocInhumado = $localizacion->guardar();


// - - - - - - - - - - INSERCION DE EXPEDIENTE - - - - - - - - - - 

// -> RECIBO Y DEFINO PARAMETROS DE EXPEDIENTE
$fechaFallecido = $_POST['txtFechaF'];
$idExpAnterior = $_POST['idExpediente'];
$idConResponsable = $_POST['numIdResponsable'];

// LETRA = Letra de apellido de Responsable
$letra =  substr(trim($_POST['txtResponsable']), 0, 1);

// ANIO = Anio fecha de fallecido
$splitFecha = explode("/", $fechaFallecido);
$anio = $splitFecha[2];

$fechaExpediente = date("d-m-Y");

// NUMERO = traer ultimo id segun la letra del apellido y segun el anio
$ultimoExpediente = Expediente::obtenerPorLetraAnio($letra, $anio);
$numero = NULL;

if ($ultimoExpediente !== null) {
    $numero = $ultimoExpediente->getNumero() + 1;
} else {
    $numero = 0;
}

// -> CREO OBJETO
$expediente = new Expediente();
$expediente->setLetra($letra);
$expediente->setNumero($numero);
$expediente->setAnio($anio);
$expediente->setFecExp($fechaExpediente);
$expediente->setFecFallecido($fechaFallecido);
$expediente->setExpediente($letra."-".$numero."-".$anio);
$expediente->setIdExpFormAnterior(intval($idExpAnterior));
$expediente->setIdLocInhumado($idLocInhumado);
$expediente->setConfirmado(0);

// -> EJECUTO FUNCION DE GUARDADO Y RECUPERO ID
$idExpediente = $expediente->guardar();


// - - - - - - - - - - INSERCION DE INTERMEDIA TRAMITES Y EXPEDIENTE- - - - - - - - - - 

// -> RECIBO PARAMETROS
$listaTramites = $_POST['itemsTramites']; // Recibe los datos como un array

// -> CREO OBJETO
$expTra = new ExpedienteTramite();
foreach ($listaTramites as $idTramite) {
	$expTra->setIdTipoTraForm($idTramite);
	$expTra->setIdExpForm($idExpediente);
	// -> EJECUTO FUNCION DE GUARDADO
	$expTra->guardar();
}

// - - - - - - - - - - INSERCION DE INTERMEDIA CONTRIBUYENTES TIPOS Y EXPEDIENTE - - - - - - - - - - 

// -> RECIBO PARAMETROS
$idConInhumado = $_POST['numIdInhumado'];
$idConResponsable = $_POST['numIdResponsable'];
$idTipoContribuyente = $_POST['cboTipoContribuyente'];

// -> CREO OBJETO
// INHUMADO
$conExpForm = new contribuyenteExpForm();
$conExpForm->setIdContribuyente($idConInhumado);
$conExpForm->setIdExpForm($idExpediente);
$conExpForm->setIdTipoCon(1);

// -> EJECUTO FUNCION DE GUARDADO
$conExpForm->guardar();

// RESPONSABLE O TITULAR
$conExpForm = new contribuyenteExpForm();
$conExpForm->setIdContribuyente($idConResponsable);
$conExpForm->setIdExpForm($idExpediente);
$conExpForm->setIdTipoCon($idTipoContribuyente);

// -> EJECUTO FUNCION DE GUARDADO
$conExpForm->guardar();


// - - - - - - - - - - INSERCION DE AUDITORIA - - - - - - - - - - 

// -> RECIBO PARAMETROS
$idUser = $usuario->getUsuario();
$fecha = date("d-m-Y");
$idAccion = 1;

// -> CREO OBJETO
$audExpForm = new auditoriaExpForm();
$audExpForm->setUsuario($idUser);
$audExpForm->setFecha($fecha);
$audExpForm->setIdExpForm($idExpediente);
$audExpForm->setIdAccion($idAccion);

// -> EJECUTO FUNCION DE GUARDADO
$audExpForm->guardar();


// - - - - - - - - - - INSERCION DE LIQUIDACION - - - - - - - - - - 

// -> SETEO PARAMETROS
$contribu = Contribuyente::obtenerPorIdParaLiquidacion($idConResponsable);
$anioCuota = date("Y");
$listaTramitesLiquidacion = TipoTramiteExpediente::obtenerTramitesExpediente($idExpediente);

$cuitcontribu = $contribu->getCuit();
$cuitFormat = substr($cuitcontribu, 0, 2) . "-" . substr($cuitcontribu, 2, 8) . "-" . substr($cuitcontribu, 10, 1);

foreach ($listaTramitesLiquidacion as $tramite) {

	$subrubro = SubRubro::obtenerPorId($tramite->getIdSubRubro());

	// -> CREO OBJETO
	$objLiquidacion = new Liquidacion();
	$objLiquidacion->setcuim(strval($cuitFormat));
	$objLiquidacion->setrespopag($contribu->getNombre());
	$objLiquidacion->setpartida(NULL);
	$objLiquidacion->setsupinm(NULL);
	$objLiquidacion->setvalfis(NULL);
	$objLiquidacion->setnro_doc($contribu->getNroDni());
	$objLiquidacion->setnomraz($contribu->getNombre());
	$objLiquidacion->setindice(NULL);
	$objLiquidacion->setmonto1v($subrubro->getImporteSujerido());
	$objLiquidacion->setprimerv($fechaExpediente);
	$objLiquidacion->setmonto2v($subrubro->getImporteSujerido());
	$objLiquidacion->setsegundov($fechaExpediente);
	$objLiquidacion->setdistribu(0);
	$objLiquidacion->setcodusuimprime($idUser);
	$objLiquidacion->setidrubro(11103);
	$objLiquidacion->setcodigoobjeto(strval($idExpediente));
	$objLiquidacion->setNroCuota('1');
	$objLiquidacion->setTextnrocuota('1');
	$objLiquidacion->setnroparacaja(NULL);
	$objLiquidacion->setpuntov(NULL);
	$objLiquidacion->setCuotasMultipleS(0);
	$objLiquidacion->setPlanPago(0);
	$objLiquidacion->setMasiva(0);
	$objLiquidacion->setVarios(1);
	$objLiquidacion->setSubRubro($subrubro->getIdSubRubro());
	$objLiquidacion->setAnioCuota(strval($anioCuota));
	$objLiquidacion->setObservaciones($subrubro->getDescripcion());


	// -> EJECUTO FUNCION DE GUARDADO
	$objLiquidacion->guardar();
}



// header("location: form_inhumacion.php");
header("location: ../../index.php?exito=1&msj=Los datos se han cargado correctamente");
exit;



?>



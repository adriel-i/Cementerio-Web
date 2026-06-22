<?php

require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Cementerio.php";
require_once "../../class/ContribuyenteExpForm.php";
require_once "../../class/TipoContribuyenteExpForm.php";

require_once "../../class/ContribuyenteDomicilio.php";
require_once "../../class/Calle.php";
require_once "../../class/Barrio.php";
require_once "../../class/Provincia.php";


// -> Recibo parametro
$idExpediente = $_POST['idExpediente'];

// -> Ejecuto funcion para traer dato
$expediente = Expediente::obtenerPorId($idExpediente);

// -> Ejecuto funcion para traer datos de domicilio
$domicilio = ContribuyenteDomicilio::obtenerPorIdContribuyente($expediente[0]->Contribuyente->getIdContribuyente());

if ($expediente[0] !== NULL) {

    $respuesta = [
        "Contribuyente" => [],
        "Expediente" => [],
        "LocalizacionInhumado" => [],
        "Cementerio" => [],
        "ContribuyenteExpForm" => [],
        "TipoContribuyente" => [],
        "Domicilio" => []
    ];

    foreach ($expediente as $exp) {
        // CONTRIBUYENTE
        $respuesta["Contribuyente"][] = [
            "IdContribuyente" => $exp->Contribuyente->getIdContribuyente(),
            "Contribuyente" => $exp->Contribuyente->getNombre(),
            "NroDni" => $exp->Contribuyente->getNroDni(),
            "Domicilio" => $exp->Contribuyente->getDomicilio(),
            "Telefono" => $exp->Contribuyente->getTelefono()
        ];

        // EXPEDIENTE
        $fecha_string =  $exp->getFecFallecido();
        $fecha_formateada = (!empty($fecha_string) && $fecha_string !== '0000-00-00')
        ? (new DateTime($fecha_string))->format('d/m/Y') : '';
        
        $respuesta["Expediente"][] = [
            "IdExpForm" => $exp->getIdExpForm(),
            "IdExpFormAnterior" => $exp->getIdExpFormAnterior(),
            "FecFallecido" => $fecha_formateada,
            "Confirmado" => $exp->getConfirmado()
        ];

        // LOCALIZACION
        $respuesta["LocalizacionInhumado"][] = [
            "IdLocInhumado" => $exp->LocalizacionInhumado->getIdLocInhumado(),
            "Ciudad" => $exp->LocalizacionInhumado->getCiudad(),
            "Provincia" => $exp->LocalizacionInhumado->getProvincia(),
            "Tumba" => $exp->LocalizacionInhumado->getTumba(),
            "Nicho" => $exp->LocalizacionInhumado->getNicho(),
            "Parcela" => $exp->LocalizacionInhumado->getParcela(),
            "Lado" => $exp->LocalizacionInhumado->getLado(),
            "Fila" => $exp->LocalizacionInhumado->getFila(),
            "Sector" => $exp->LocalizacionInhumado->getSector(),
            "Solar" => $exp->LocalizacionInhumado->getSolar(),
            "BajoTierra" => $exp->LocalizacionInhumado->getBajoTierra(),
            "Nichera" => $exp->LocalizacionInhumado->getNichera(),
            "Panteon" => $exp->LocalizacionInhumado->getPanteon(),
            "Libre" => $exp->LocalizacionInhumado->getLibre()
        ];

        // CEMENTERIO
        $respuesta["Cementerio"][] = [
            "IdCementerio" => $exp->Cementerio->getIdCementerio(),
            "Nombre" => $exp->Cementerio->getNombre()
        ];

        // RELA CONTRIBUYENTE EXPEDIENTE
        $respuesta["ContribuyenteExpForm"][] = [
            "IdConExpForm" => $exp->ContribuyenteExpForm->getIdConExpForm(),
            "IdTipoCon" => $exp->ContribuyenteExpForm->getIdTipoCon()
        ];

        // TIPO DE CONTRIBUYENTE
        $tipoContribuyente = 
        TipoContribuyenteExpForm::obtenerPorId($exp->ContribuyenteExpForm->getIdTipoCon());
        $respuesta["TipoContribuyente"][] = [
            "Descripcion" => $tipoContribuyente->getDescripcion()
        ];

        // DOMICILIO
        $respuesta["Domicilio"][] = [
            "Id" => $domicilio->getId(),
            "Domicilio" => $domicilio->getDomicilio(),
            "Altura" => $domicilio->getAltura(),
            "Calle" => trim($domicilio->getCalle() ? $domicilio->getCalle()->getDetalle() : ""),
            "Barrio" => trim($domicilio->getBarrio() ? $domicilio->getBarrio()->getDetalle() : ""),
            "Provincia" => trim($domicilio->getProvincia() ? $domicilio->getProvincia()->getProvincia() : "")
        ];
    }

}

// Convertir a JSON y enviar
header('Content-Type: application/json');
echo json_encode($respuesta);
exit();

?>

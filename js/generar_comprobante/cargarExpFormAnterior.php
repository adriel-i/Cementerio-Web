<?php

require_once "../../class/Expediente.php";
require_once "../../class/Contribuyente.php";
require_once "../../class/LocalizacionInhumado.php";
require_once "../../class/Cementerio.php";
require_once "../../class/ContribuyenteExpForm.php";

// -> Recibo parametro
$idExpediente = $_POST['idExpediente'];

// -> Ejecuto funcion para traer dato
$expediente = Expediente::obtenerPorId($idExpediente);

if ($expediente[0] !== NULL) {

    $respuesta = [
        "Contribuyente" => [],
        "Expediente" => [],
        "LocalizacionInhumado" => [],
        "Cementerio" => [],
        "ContribuyenteExpForm" => []
    ];

    foreach ($expediente as $exp) {
        $respuesta["Contribuyente"][] = [
            "IdContribuyente" => $exp->Contribuyente->getIdContribuyente(),
            "Contribuyente" => $exp->Contribuyente->getNombre(),
            "NroDni" => $exp->Contribuyente->getNroDni(),
            "Domicilio" => $exp->Contribuyente->getDomicilio(),
            "Telefono" => $exp->Contribuyente->getTelefono()
        ];

        $respuesta["Expediente"][] = [
            "IdExpForm" => $exp->getIdExpForm(),
            "IdExpFormAnterior" => $exp->getIdExpFormAnterior(),
            "FecFallecido" => $exp->getFecFallecido()->format('d/m/Y')
        ];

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
            "Nichera" => $exp->LocalizacionInhumado->getNichera(),
            "Panteon" => $exp->LocalizacionInhumado->getPanteon(),
            "Libre" => $exp->LocalizacionInhumado->getLibre()
        ];

        $respuesta["Cementerio"][] = [
            "IdCementerio" => $exp->Cementerio->getIdCementerio(),
            "Nombre" => $exp->Cementerio->getNombre()
        ];

        $respuesta["ContribuyenteExpForm"][] = [
            "IdConExpForm" => $exp->ContribuyenteExpForm->getIdConExpForm(),
            "IdTipoCon" => $exp->ContribuyenteExpForm->getIdTipoCon()
        ];
    }

}

// Convertir a JSON y enviar
header('Content-Type: application/json');
echo json_encode($respuesta);
exit();

?>
